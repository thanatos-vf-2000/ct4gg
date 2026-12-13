<?php
/**
 * Class Desactive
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
namespace CT4GG\Core;

class Deactivate {


	public static function deactivate() {
		flush_rewrite_rules();
		if ( get_option( CT4GG_NAME . '_plugin' ) ) {
			delete_option( CT4GG_NAME . '_plugin' );
		}
	}
}
