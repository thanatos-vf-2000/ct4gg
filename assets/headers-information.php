<?php
/**
 * Header Information options to check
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
 * @since	  1.5.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'x-powered-by'        => array(
		'name'        => 'X-Powered-By',
		'description' => __( 'X Powered By', 'ct4gg' ),
		'link'        => '',
		'type'        => 'warning',
	),
	'server'              => array(
		'name'        => 'Server',
		'description' => __( 'Server', 'ct4gg' ),
		'link'        => '',
		'type'        => 'error',
	),
	'x-aspnet-version'    => array(
		'name'        => 'X-AspNet-Version',
		'description' => __( 'X AspNet Version', 'ct4gg' ),
		'link'        => '',
		'type'        => 'warning',
	),
	'x-aspnetmvc-version' => array(
		'name'        => 'X-AspNetMvc-Version',
		'description' => __( 'X AspNetMvc Version', 'ct4gg' ),
		'link'        => '',
		'type'        => 'warning',
	),
);
