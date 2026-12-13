<?php
/**
 * Template wpconfig
 *
 * Handles POST actions for the WP Config page (apply options, regenerate salts,
 * restore / delete backups) then renders the page template.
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

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use CT4GG\Api\FileWpConfig;

$wpconfig_file  = new FileWpConfig();
$wpconfig_nonce = wp_create_nonce( CT4GG_NAME . '-opt' );

// -------------------------------------------------------------------------
// Handle POST actions
// -------------------------------------------------------------------------

if (
	isset( $_POST[ CT4GG_NAME . '-verif' ] ) &&
	wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ CT4GG_NAME . '-verif' ] ) ), CT4GG_NAME . '-opt' )
) {
	// --- Apply options from Dashboard settings to wp-config.php ---
	if ( isset( $_POST['submit-build-wpconfig'] ) ) {

		if ( ! $wpconfig_file->is_writable() ) {
			self::view(
				'wpconfig',
				array(
					'type'  => 'not-writable',
					'nonce' => $wpconfig_nonce,
				)
			);
		} else {
			$opt    = get_option( CT4GG_NAME . '_plugin' );
			$errors = 0;

			// — Logs & debug —
			$bool_constants = array(
				'WP_DEBUG'                   => 'wpconfig_debug_enable',
				'WP_DEBUG_LOG'               => 'wpconfig_debug_log',
				'WP_DEBUG_DISPLAY'           => 'wpconfig_debug_display',
				'SCRIPT_DEBUG'               => 'wpconfig_script_debug',
				'SAVEQUERIES'                => 'wpconfig_savequeries',
				// — Mises à jour —
				'DISALLOW_FILE_EDIT'         => 'wpconfig_disallow_file_edit',
				'DISALLOW_FILE_MODS'         => 'wpconfig_disallow_file_mods',
				'AUTOMATIC_UPDATER_DISABLED' => 'wpconfig_automatic_updater_disabled',
				'WP_CACHE'                   => 'wpconfig_wp_cache',
				'DISABLE_WP_CRON'            => 'wpconfig_wpcron_disable',
				'CONCATENATE_SCRIPTS'        => 'wpconfig_concatenate_scripts',
				'FORCE_SSL_ADMIN'            => 'wpconfig_force_ssl_admin',
			);
			foreach ( $bool_constants as $constant => $option_key ) {
				$value = ! empty( $opt[ $option_key ] );
				if ( ! $wpconfig_file->set_bool_constant( $constant, $value ) ) {
					++$errors;
				}
			}

			// — WP_AUTO_UPDATE_CORE (mixed: false | 'minor' | true) —
			$auto_update = $opt['wpconfig_wp_auto_update_core'] ?? 'minor';
			if ( 'true' === $auto_update ) {
				$wpconfig_file->set_mixed_constant( 'WP_AUTO_UPDATE_CORE', true );
			} elseif ( 'false' === $auto_update ) {
				$wpconfig_file->set_mixed_constant( 'WP_AUTO_UPDATE_CORE', false );
			} else {
				$wpconfig_file->set_mixed_constant( 'WP_AUTO_UPDATE_CORE', 'minor' );
			}

			// — Memory limits (strings) —
			$string_constants = array(
				'WP_MEMORY_LIMIT'     => 'wpconfig_wp_memory_limit',
				'WP_MAX_MEMORY_LIMIT' => 'wpconfig_wp_max_memory_limit',
			);
			foreach ( $string_constants as $constant => $option_key ) {
				$value = sanitize_text_field( $opt[ $option_key ] ?? '' );
				if ( '' !== $value ) {
					if ( ! $wpconfig_file->set_string_constant( $constant, $value ) ) {
						++$errors;
					}
				}
			}

			// — Table prefix —
			$table_prefix = sanitize_text_field( $opt['wpconfig_table_prefix'] ?? '' );
			if ( '' !== $table_prefix ) {
				$wpconfig_file->set_table_prefix( $table_prefix );
			}

			// — WP_POST_REVISIONS —
			$revisions = $opt['wpconfig_wp_post_revisions'] ?? '';
			if ( '' !== $revisions ) {
				if ( 'false' === $revisions ) {
					$wpconfig_file->set_mixed_constant( 'WP_POST_REVISIONS', false );
				} else {
					$wpconfig_file->set_mixed_constant( 'WP_POST_REVISIONS', (int) $revisions );
				}
			}

			// — EMPTY_TRASH_DAYS —
			$trash_days = (int) ( $opt['wpconfig_empty_trash_days'] ?? 0 );
			if ( $trash_days > 0 ) {
				$wpconfig_file->set_mixed_constant( 'EMPTY_TRASH_DAYS', $trash_days );
			}

			if ( $errors > 0 ) {
				self::view(
					'wpconfig',
					array(
						'type'  => 'update-ko',
						'nonce' => $wpconfig_nonce,
					)
				);
			} else {
				self::view(
					'wpconfig',
					array(
						'type'  => 'update-ok',
						'nonce' => $wpconfig_nonce,
					)
				);
			}
		}

		// --- Regenerate salts ---
	} elseif ( isset( $_POST['submit-wpconfig-salts'] ) ) {
		$result = $wpconfig_file->regenerate_salts();
		if ( true === $result ) {
			self::view(
				'wpconfig',
				array(
					'type'  => 'salts-ok',
					'nonce' => $wpconfig_nonce,
				)
			);
		} else {
			self::view(
				'wpconfig',
				array(
					'type'  => 'salts-ko',
					'nonce' => $wpconfig_nonce,
				)
			);
		}

		// --- Restore backup ---
	} elseif ( isset( $_POST['submit-wpconfig-restore'] ) && isset( $_POST['ct4gg-wpconfig-backup'] ) ) {
		$backup = sanitize_text_field( wp_unslash( $_POST['ct4gg-wpconfig-backup'] ) );
		if ( $wpconfig_file->restore_backup( $backup ) ) {
			self::view(
				'wpconfig',
				array(
					'type'  => 'restore-ok',
					'nonce' => $wpconfig_nonce,
				)
			);
		} else {
			self::view(
				'wpconfig',
				array(
					'type'  => 'restore-ko',
					'nonce' => $wpconfig_nonce,
				)
			);
		}

		// --- Delete backup ---
	} elseif ( isset( $_POST['submit-wpconfig-delete'] ) && isset( $_POST['ct4gg-wpconfig-backup'] ) ) {
		$backup = sanitize_text_field( wp_unslash( $_POST['ct4gg-wpconfig-backup'] ) );
		if ( $wpconfig_file->delete_backup( $backup ) ) {
			self::view(
				'wpconfig',
				array(
					'type'  => 'delete-ok',
					'nonce' => $wpconfig_nonce,
				)
			);
		} else {
			self::view(
				'wpconfig',
				array(
					'type'  => 'delete-ko',
					'nonce' => $wpconfig_nonce,
				)
			);
		}
	}
}

// -------------------------------------------------------------------------
// Render page
// -------------------------------------------------------------------------

self::get_template( array( 'header', 'wpconfig/nav-tabs', 'wpconfig/tab-content', 'footer' ) );
