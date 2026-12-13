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
 * @since	  1.4.23
 */
namespace CT4GG\Core;

class I18n {
	public function register() {
		add_action( 'init', array( $this, 'init' ) );
	}

	public function init() {
		if ( is_textdomain_loaded( 'ct4gg' ) ) {
			return;
		}
		load_plugin_textdomain( 'ct4gg', false, CT4GG_PATH . '/languages' );
	}
}
