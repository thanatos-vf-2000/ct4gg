<?php
/**
 * Page HTAccess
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
 * @since	  1.5.3
 */

namespace CT4GG\Pages;

use CT4GG\Core\BaseController;
use CT4GG\Api\SettingsApi;
use CT4GG\Api\Callbacks\AdminCallbacks;

/**
 *
 */
class HTAccess extends BaseController {


	public $callbacks;

	public $subpages = array();

	public $settings;

	public function register() {
		$this->settings = new SettingsApi();

		$this->callbacks = new AdminCallbacks();

		$this->setSubpages();

		$this->settings->add_sub_pages( $this->subpages )->register();
	}

	public function setSubpages() {
		$this->subpages = array(
			array(
				'parent_slug' => CT4GG_NAME . '_plugin',
				'page_title'  => 'Htaccess',
				'menu_title'  => 'Htaccess',
				'capability'  => 'manage_options',
				'menu_slug'   => CT4GG_NAME . '_htaccess',
				'callback'    => array( $this->callbacks, 'adminHtaccess' ),
			),
		);
	}
}
