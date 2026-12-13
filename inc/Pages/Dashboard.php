<?php
/**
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
 * @since	  1.6.0
 */

namespace CT4GG\Pages;

use CT4GG\Api\SettingsApi;
use CT4GG\Core\BaseController;
use CT4GG\Api\Callbacks\AdminCallbacks;
use CT4GG\Api\Callbacks\ManagerCallbacks;

/**
 *
 */
class Dashboard extends BaseController {


	public $settings;

	public $callbacks;

	public $callbacks_mngr;

	public $pages = array();

	public function register() {
		$this->settings = new SettingsApi();

		$this->callbacks = new AdminCallbacks();

		$this->callbacks_mngr = new ManagerCallbacks();

		$this->setPages();

		$this->set_settings();
		$this->set_sections();
		$this->set_fields();

		$this->settings->add_pages( $this->pages )->with_sub_page( ct4gg_t( 'Settings', 'ct4gg' ) )->register();
	}

	public function setPages() {
		// $icon_svg = CT4GG_URL . 'assets/img/logo-end.png';
		if ( ! function_exists( 'get_plugin_data' ) ) {
			include_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		$plugin_data = get_plugin_data( CT4GG_FILE, false, false );
		$this->pages = array(
			array(
				'page_title' => $plugin_data['Name'],
				'menu_title' => ucwords( CT4GG_NAME ),
				'capability' => 'manage_options',
				'menu_slug'  => CT4GG_NAME . '_plugin',
				'callback'   => array( $this->callbacks, 'adminDashboard' ),
				'icon_url'   => 'dashicons-admin-generic',
				'position'   => 110,
			),
		);
	}
	public function set_settings() {
		$args = array(
			array(
				'option_group' => CT4GG_NAME . '_plugin_settings',
				'option_name'  => CT4GG_NAME . '_plugin',
				'callback'     => array( $this->callbacks_mngr, 'checkboxSanitize' ),
			),
		);

		$this->settings->set_settings( $args );
	}

	public function set_sections() {
		$args = array(
			array(
				'id'       => CT4GG_NAME . '_admin_index',
				'title'    => ct4gg_t( 'Settings Manager', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'adminIndexSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_header_check',
				'title'    => ct4gg_t( 'Security headers check', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'adminHeaderCheckManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_admin_login',
				'title'    => ct4gg_t( 'Login Manager screen', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'adminLoginSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_login',
				'title'    => ct4gg_t( 'Login Custom', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'loginSettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_admin_setting',
				'title'    => ct4gg_t( 'Administration - Settings Manager', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'adminSettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_post_setting',
				'title'    => ct4gg_t( 'Post - Settings Manager', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'postSettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_socialbuttons',
				'title'    => ct4gg_t( 'Social Buttons', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'socialbuttonsSettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_htaccess',
				'title'    => ct4gg_t( 'Htaccess', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'htaccessSettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_robots',
				'title'    => ct4gg_t( 'Robots', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'robotsSettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_llms',
				'title'    => ct4gg_t( 'Llms', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'llmsSettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_humans',
				'title'    => ct4gg_t( 'Humans', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'humansSettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
			array(
				'id'       => CT4GG_NAME . '_security',
				'title'    => ct4gg_t( 'Security', 'ct4gg' ),
				'callback' => array( $this->callbacks_mngr, 'securitySettingSectionManager' ),
				'page'     => CT4GG_NAME . '_plugin',
			),
		);

		$this->settings->set_sections( $args );
	}

	public function set_fields() {
		$args         = array();
		$defaults     = $this->get_customizer_configuration_defaults();
		$all_defaults = $this->load_php_config( CT4GG_PATH . 'assets/defaults.php' );
		$all_options  = $this->load_php_config( CT4GG_PATH . 'assets/options.php' );

		foreach ( $this->managers as $key => $value ) {
			$value = ( '' === $value ) ? $all_options[ $key ] : $value;
			if ( ! in_array( $key, array( 'version', 't' ), true ) ) {
				$config = wp_parse_args( $all_defaults[ $key ], $defaults );
				switch ( $config['type'] ) {
					case 'checkboxField':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'checkboxField' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'class'       => 'ct4gg-ui-toggle',
							),
						);
						break;
					case 'listField':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'listField' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'class'       => 'ct4gg-ui-toggle',
								'choices'     => $config['choices'],
							),
						);
						break;
					case 'imageField':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'imageField' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'class'       => 'ct4gg-ui-toggle',
								'height'      => $config['height'],
								'width'       => $config['width'],
							),
						);
						break;
					case 'colorField':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'colorField' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'class'       => 'ct4gg-ui-toggle',
							),
						);
						break;
					case 'textField':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'textField' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'class'       => 'ct4gg-ui-toggle',
							),
						);
						break;
					case 'textFieldUrl':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'textFieldUrl' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'class'       => 'ct4gg-ui-toggle',
							),
						);
						break;
					case 'textAreaField':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'textAreaField' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'cols'        => $config['cols'],
								'rows'        => $config['rows'],
								'class'       => 'ct4gg-ui-toggle',
							),
						);
						break;
					case 'dateField':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'dateField' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'class'       => 'ct4gg-ui-toggle',
							),
						);
						break;
					case 'timeField':
						$args[] = array(
							'id'       => $key,
							'title'    => $config['title'],
							'callback' => array( $this->callbacks_mngr, 'timeField' ),
							'page'     => CT4GG_NAME . '_plugin',
							'section'  => $config['section'],
							'args'     => array(
								'option_name' => CT4GG_NAME . '_plugin',
								'label_for'   => $key,
								'value'       => $value,
								'message'     => $config['message'],
								'class'       => 'ct4gg-ui-toggle',
							),
						);
						break;
				}
			}
		}

		$this->settings->set_fields( $args );
	}

	private function get_customizer_configuration_defaults() {
		return apply_filters(
			'ct4gg_customizer_configuration_defaults',
			array(
				'type'    => null,
				'title'   => null,
				'message' => '',
				'section' => CT4GG_NAME . '_admin_index',
				'height'  => null,
				'width'   => null,
				'cols'    => 50,
				'rows'    => 5,
			)
		);
	}

	private function load_php_config( $path ) {
		if ( ! file_exists( $path ) ) {
			return array();
		}
		$content = include $path;
		return $content;
	}
}
