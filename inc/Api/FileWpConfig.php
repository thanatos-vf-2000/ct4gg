<?php
/**
 * File WpConfig
 *
 * Reads, edits and writes wp-config.php constants safely.
 * A timestamped backup is created before every write.
 *
 * PHP version 8
 *
 * @category  PHP
 * @package   CT4GGPlugin
 * @author    Franck VANHOUCKE <ct4gg@ginkgos.net>
 * @copyright 2021-2026 Copyright 2026, Inc. All rights reserved.
 * @license   GNU General Public License version 2 or later
 * @version   1.7.0 GIT:https://github.com/thanatos-vf-2000/ct4gg
 * @link      https://ginkgos.net
 * @since     1.7.0
 */

namespace CT4GG\Api;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class FileWpConfig
 */
class FileWpConfig {

	/** @var string Absolute path to wp-config.php */
	private string $config_path;

	/** Marker used by WordPress before which we inject new constants */
	const WP_MARKER = "/* That's all, stop editing!";

	/** Regex matching the 8-key salt block WordPress generates */
	const SALT_BLOCK_REGEX = "/(define\(\s*'AUTH_KEY'.*?define\(\s*'NONCE_SALT'[^\)]*\);)/s";

	/**
	 * Constructor — locates wp-config.php (may live one level above ABSPATH).
	 */
	public function __construct() {
		$candidate = ABSPATH . 'wp-config.php';
		if ( file_exists( $candidate ) ) {
			$this->config_path = $candidate;
		} else {
			$this->config_path = dirname( ABSPATH ) . '/wp-config.php';
		}
	}

	// -------------------------------------------------------------------------
	// Public API
	// -------------------------------------------------------------------------

	/**
	 * Returns the absolute path to wp-config.php.
	 */
	public function get_path(): string {
		return $this->config_path;
	}

	/**
	 * Returns true when the file exists and is writable.
	 */
	public function is_writable(): bool {
		return file_exists( $this->config_path ) && is_writable( $this->config_path );
	}

	/**
	 * Returns the raw file content.
	 */
	public function read(): string {
		if ( ! file_exists( $this->config_path ) ) {
			return '';
		}
		$content = file_get_contents( $this->config_path );
		return ( false === $content ) ? '' : $content;
	}

	/**
	 * Sets a boolean constant (true/false) in wp-config.php.
	 * Creates the constant if it does not exist yet.
	 *
	 * @param string $name  Constant name, e.g. 'WP_DEBUG'.
	 * @param bool   $value Desired value.
	 * @return bool  True on success.
	 */
	public function set_bool_constant( string $name, bool $value ): bool {
		$content = $this->read();
		if ( '' === $content ) {
			return false;
		}

		$php_val = $value ? 'true' : 'false';
		$pattern = "/define\(\s*'" . preg_quote( $name, '/' ) . "'\s*,\s*(true|false)\s*\);/";
		$replace = "define( '" . $name . "', " . $php_val . ' );';

		if ( preg_match( $pattern, $content ) ) {
			$content = preg_replace( $pattern, $replace, $content );
		} else {
			$content = $this->inject_before_marker( $content, $replace );
		}

		return $this->write( $content );
	}

	/**
	 * Sets a string constant in wp-config.php.
	 * Creates the constant if it does not exist yet.
	 *
	 * @param string $name  Constant name, e.g. 'DB_NAME'.
	 * @param string $value Desired value (will be single-quoted in the file).
	 * @return bool  True on success.
	 */
	public function set_string_constant( string $name, string $value ): bool {
		$content = $this->read();
		if ( '' === $content ) {
			return false;
		}

		$escaped = addslashes( $value );
		$pattern = "/define\(\s*'" . preg_quote( $name, '/' ) . "'\s*,\s*'[^']*'\s*\);/";
		$replace = "define( '" . $name . "', '" . $escaped . "' );";

		if ( preg_match( $pattern, $content ) ) {
			$content = preg_replace( $pattern, $replace, $content );
		} else {
			$content = $this->inject_before_marker( $content, $replace );
		}

		return $this->write( $content );
	}

	/**
	 * Sets the $table_prefix variable.
	 *
	 * @param string $prefix New prefix, e.g. 'wp_'.
	 * @return bool True on success.
	 */
	public function set_table_prefix( string $prefix ): bool {
		$content = $this->read();
		if ( '' === $content ) {
			return false;
		}

		$escaped = addslashes( $prefix );
		$pattern = '/\$table_prefix\s*=\s*\'[^\']*\'\s*;/';
		$replace = "\$table_prefix = '" . $escaped . "';";

		if ( preg_match( $pattern, $content ) ) {
			$content = preg_replace( $pattern, $replace, $content );
		} else {
			$content = $this->inject_before_marker( $content, $replace );
		}

		return $this->write( $content );
	}

	/**
	 * Sets a constant that can hold an integer, 'minor', 'true' or 'false'.
	 * Used for WP_AUTO_UPDATE_CORE, WP_POST_REVISIONS, etc.
	 *
	 * @param string          $name  Constant name.
	 * @param string|int|bool $value Value to set.
	 * @return bool True on success.
	 */
	public function set_mixed_constant( string $name, $value ): bool {
		$content = $this->read();
		if ( '' === $content ) {
			return false;
		}

		// Determine how to render the value in PHP source
		if ( is_bool( $value ) ) {
			$php_val = $value ? 'true' : 'false';
		} elseif ( is_int( $value ) ) {
			$php_val = (string) $value;
		} else {
			// string literals like 'minor'
			$php_val = "'" . addslashes( (string) $value ) . "'";
		}

		$pattern = "/define\(\s*'" . preg_quote( $name, '/' ) . "'\s*,\s*[^)]*\s*\);/";
		$replace = "define( '" . $name . "', " . $php_val . ' );';

		if ( preg_match( $pattern, $content ) ) {
			$content = preg_replace( $pattern, $replace, $content );
		} else {
			$content = $this->inject_before_marker( $content, $replace );
		}

		return $this->write( $content );
	}

	/**
	 * Fetches fresh salts from the WordPress API and replaces the existing
	 * AUTH_KEY … NONCE_SALT block in wp-config.php.
	 *
	 * @return bool|string True on success, error message string on failure.
	 */
	public function regenerate_salts() {
		$response = wp_remote_get( 'https://api.wordpress.org/secret-key/1.1/salt/' );

		if ( is_wp_error( $response ) ) {
			return $response->get_error_message();
		}

		$salts = wp_remote_retrieve_body( $response );
		if ( empty( $salts ) ) {
			return __( 'Empty response from WordPress API.', 'ct4gg' );
		}

		$content = $this->read();
		if ( '' === $content ) {
			return __( 'Cannot read wp-config.php.', 'ct4gg' );
		}

		if ( preg_match( self::SALT_BLOCK_REGEX, $content ) ) {
			$content = preg_replace( self::SALT_BLOCK_REGEX, trim( $salts ), $content );
		} else {
			// No existing block: inject before marker
			$content = $this->inject_before_marker( $content, trim( $salts ) );
		}

		return $this->write( $content ) ? true : __( 'Write failed.', 'ct4gg' );
	}

	/**
	 * Returns a list of timestamped backup files for wp-config.php.
	 *
	 * @return array<string> Basenames, newest first.
	 */
	public function list_backups(): array {
		$dir   = dirname( $this->config_path );
		$files = glob( $dir . '/wp-config.php.bak-*' );
		if ( ! $files ) {
			return array();
		}
		rsort( $files );
		return array_map( 'basename', $files );
	}

	/**
	 * Restores wp-config.php from a given backup basename.
	 *
	 * @param string $backup_basename e.g. 'wp-config.php.bak-20261208-120000'.
	 * @return bool True on success.
	 */
	public function restore_backup( string $backup_basename ): bool {
		$dir    = dirname( $this->config_path );
		$source = $dir . '/' . $backup_basename;

		// Safety: only accept files matching our naming pattern
		if ( ! preg_match( '/^wp-config\.php\.bak-\d{8}-\d{6}$/', $backup_basename ) ) {
			return false;
		}
		if ( ! file_exists( $source ) ) {
			return false;
		}

		return copy( $source, $this->config_path );
	}

	/**
	 * Deletes a backup file.
	 *
	 * @param string $backup_basename Basename of the backup to delete.
	 * @return bool True on success.
	 */
	public function delete_backup( string $backup_basename ): bool {
		$dir  = dirname( $this->config_path );
		$path = $dir . '/' . $backup_basename;

		if ( ! preg_match( '/^wp-config\.php\.bak-\d{8}-\d{6}$/', $backup_basename ) ) {
			return false;
		}
		if ( ! file_exists( $path ) ) {
			return false;
		}

		return wp_delete_file( $path );
	}

	// -------------------------------------------------------------------------
	// Private helpers
	// -------------------------------------------------------------------------

	/**
	 * Injects $line before the WordPress "stop editing" marker.
	 * Falls back to appending before closing PHP tag if marker is absent.
	 */
	private function inject_before_marker( string $content, string $line ): string {
		if ( str_contains( $content, self::WP_MARKER ) ) {
			return str_replace( self::WP_MARKER, $line . "\n" . self::WP_MARKER, $content );
		}
		// Fallback: append before closing tag if present
		return rtrim( $content ) . "\n" . $line . "\n";
	}

	/**
	 * Creates a timestamped backup then writes $content to wp-config.php.
	 *
	 * @param string $content New file content.
	 * @return bool True on success.
	 */
	private function write( string $content ): bool {
		// Create backup
		$backup = $this->config_path . '.bak-' . gmdate( 'Ymd-His' );
		copy( $this->config_path, $backup );

		$result = file_put_contents( $this->config_path, $content );
		return ( false !== $result );
	}
}
