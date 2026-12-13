<?php
/**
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

return array(
	array(
		'type'     => 'section',
		'section'  => CT4GG_NAME . '_logo_section',
		'title'    => __( 'Logo', 'ct4gg' ),
		'priority' => 5,
	),
	array(
		'type'              => 'opt-toggle',
		'section'           => CT4GG_NAME . '_logo_section',
		'title'             => __( 'Disable Logo?', 'ct4gg' ),
		'name'              => CT4GG_NAME . '_options[' . CT4GG_NAME . '_logo_show]',
		'sanitize_callback' => 'absint',
		'priority'          => 5,
	),
	array(
		'type'              => 'opt-image',
		'section'           => CT4GG_NAME . '_logo_section',
		'title'             => __( 'Logo', 'ct4gg' ),
		'name'              => CT4GG_NAME . '_options[' . CT4GG_NAME . '_logo]',
		'sanitize_callback' => 'esc_url_raw',
		'priority'          => 10,
	),
	array(
		'type'              => 'option-default',
		'section'           => CT4GG_NAME . '_logo_section',
		'title'             => __( 'Logo URL', 'ct4gg' ),
		'name'              => CT4GG_NAME . '_options[' . CT4GG_NAME . '_logo_link]',
		'default'           => 'https://wordpress.org/',
		'sanitize_callback' => 'esc_url_raw',
		'priority'          => 15,
		'description'       => __( 'The page where your logo will take you.', 'ct4gg' ),
	),

);
