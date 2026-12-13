<?php
/**
 * Page WpConfig
 *
 * Registers the "WP Config" submenu page under the CT4GG menu.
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

namespace CT4GG\Pages;

use CT4GG\Core\BaseController;
use CT4GG\Api\SettingsApi;
use CT4GG\Api\Callbacks\AdminCallbacks;
use CT4GG\Api\Callbacks\ManagerCallbacks;

/**
 * Class WpConfig
 */
class WpConfig extends BaseController {

	public $callbacks;

	public $callbacks_manager;

	public $subpages = array();

	public $settings = array();

	public $sections = array();

	public $fields = array();

	public SettingsApi $settings_api;

	public function register() {
		$this->settings_api      = new SettingsApi();
		$this->callbacks         = new AdminCallbacks();
		$this->callbacks_manager = new ManagerCallbacks();

		$this->set_subpages();
		$this->set_settings();
		$this->set_sections();
		$this->set_fields();

		$this->settings_api
			->add_sub_pages( $this->subpages )
			->set_settings( $this->settings )
			->set_sections( $this->sections )
			->set_fields( $this->fields )
			->register();
	}

	// -------------------------------------------------------------------------
	// Menu
	// -------------------------------------------------------------------------

	public function set_subpages() {
		$this->subpages = array(
			array(
				'parent_slug' => CT4GG_NAME . '_plugin',
				'page_title'  => __( 'WP Config', 'ct4gg' ),
				'menu_title'  => __( 'WP Config', 'ct4gg' ),
				'capability'  => 'manage_options',
				'menu_slug'   => CT4GG_NAME . '_wpconfig',
				'callback'    => array( $this->callbacks, 'adminWpConfig' ),
			),
		);
	}

	// -------------------------------------------------------------------------
	// Settings / Sections / Fields (Dashboard tab — options only)
	// -------------------------------------------------------------------------

	public function set_settings() {
		$this->settings = array(
			array(
				'option_group' => CT4GG_NAME . '_settings_group',
				'option_name'  => CT4GG_NAME . '_plugin',
				'callback'     => array( $this->callbacks_manager, 'checkboxSanitize' ),
			),
		);
	}

	public function set_sections() {
		$this->sections = array(
			array(
				'id'       => CT4GG_NAME . '_wpconfig_logs',
				'title'    => __( 'Logs & Debug', 'ct4gg' ),
				'callback' => array( $this->callbacks_manager, 'wpConfigLogsSectionManager' ),
				'page'     => CT4GG_NAME . '_wpconfig',
			),
			array(
				'id'       => CT4GG_NAME . '_wpconfig_salts',
				'title'    => __( 'Clés de salage', 'ct4gg' ),
				'callback' => array( $this->callbacks_manager, 'wpConfigSaltsSectionManager' ),
				'page'     => CT4GG_NAME . '_wpconfig',
			),
			array(
				'id'       => CT4GG_NAME . '_wpconfig_db',
				'title'    => __( 'Base de données', 'ct4gg' ),
				'callback' => array( $this->callbacks_manager, 'wpConfigDbSectionManager' ),
				'page'     => CT4GG_NAME . '_wpconfig',
			),
			array(
				'id'       => CT4GG_NAME . '_wpconfig_advanced',
				'title'    => __( 'Options avancées', 'ct4gg' ),
				'callback' => array( $this->callbacks_manager, 'wpConfigAdvancedSectionManager' ),
				'page'     => CT4GG_NAME . '_wpconfig',
			),
		);
	}

	public function set_fields() {
		$all_defaults = $this->load_php_config( CT4GG_PATH . 'assets/defaults.php' );
		$option       = get_option( CT4GG_NAME . '_plugin' );

		foreach ( $all_defaults as $key => $args ) {
			if ( ! isset( $args['section'] ) ) {
				continue;
			}
			// Only fields belonging to the wpconfig sections
			if ( ! str_starts_with( $args['section'], CT4GG_NAME . '_wpconfig' ) ) {
				continue;
			}

			$this->fields[] = array(
				'id'       => $key,
				'title'    => $args['title'],
				'callback' => array( $this->callbacks_manager, $args['type'] ),
				'page'     => CT4GG_NAME . '_wpconfig',
				'section'  => $args['section'],
				'args'     => array(
					'option_name' => CT4GG_NAME . '_plugin',
					'label_for'   => $key,
					'class'       => CT4GG_NAME . '-admin-field',
					'value'       => isset( $option[ $key ] ) ? $option[ $key ] : ( $args['default'] ?? '' ),
					'message'     => $args['message'] ?? '',
					'choices'     => $args['choices'] ?? array(),
					'rows'        => $args['rows'] ?? 5,
					'cols'        => $args['cols'] ?? 80,
					'height'      => $args['height'] ?? '84px',
					'width'       => $args['width'] ?? '84px',
				),
			);
		}
	}

	/**
	 * Load a PHP config file (wrapper around Options::load_php_config).
	 */
	private function load_php_config( string $path ): array {
		if ( ! file_exists( $path ) ) {
			return array();
		}
		$content = include $path;
		return is_array( $content ) ? $content : array();
	}
}
