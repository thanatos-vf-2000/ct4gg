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
		'section'  => CT4GG_NAME . '_other_section',
		'title'    => __( 'Other', 'ct4gg' ),
		'priority' => 20,
	),
	array(
		'type'              => 'opt-toggle',
		'section'           => CT4GG_NAME . '_other_section',
		'title'             => __( 'Disable Register Link?', 'ct4gg' ),
		'name'              => CT4GG_NAME . '_options[' . CT4GG_NAME . '_field_register_link]',
		'sanitize_callback' => 'absint',
		'priority'          => 5,
		'default'           => false,
	),
	array(
		'type'              => 'opt-toggle',
		'section'           => CT4GG_NAME . '_other_section',
		'title'             => __( 'Disable Lost Password?', 'ct4gg' ),
		'name'              => CT4GG_NAME . '_options[' . CT4GG_NAME . '_field_lost_password]',
		'sanitize_callback' => 'absint',
		'priority'          => 10,
		'default'           => false,
	),
	array(
		'type'              => 'opt-toggle',
		'section'           => CT4GG_NAME . '_other_section',
		'title'             => __( 'Disable "Back to Website"?', 'ct4gg' ),
		'name'              => CT4GG_NAME . '_options[' . CT4GG_NAME . '_field_back_blog]',
		'sanitize_callback' => 'absint',
		'priority'          => 15,
		'default'           => false,
	),
	array(
		'type'              => 'opt-color',
		'section'           => CT4GG_NAME . '_other_section',
		'title'             => __( 'Text Color', 'ct4gg' ),
		'name'              => CT4GG_NAME . '_options[' . CT4GG_NAME . '_other_color]',
		'default'           => '#999',
		'sanitize_callback' => 'sanitize_hex_color',
		'priority'          => 20,
	),
	array(
		'type'              => 'opt-color',
		'section'           => CT4GG_NAME . '_other_section',
		'title'             => __( 'ext Color (Hover)', 'ct4gg' ),
		'name'              => CT4GG_NAME . '_options[' . CT4GG_NAME . '_other_color_hover]',
		'default'           => '#2EA2CC',
		'sanitize_callback' => 'sanitize_hex_color',
		'priority'          => 25,
	),
);
