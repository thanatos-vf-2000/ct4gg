<?php
/**
 * Template Nav Tabs — WP Config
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

$current_tab = isset( $_POST['tab'] ) ? sanitize_text_field( wp_unslash( $_POST['tab'] ) ) : 'tab-1';
?>
<ul class="nav ct4gg-nav-tabs">
	<li class="<?php echo esc_attr( 'tab-1' === $current_tab || ! isset( $_POST['tab'] ) ? 'active' : '' ); ?>">
		<a href="#tab-1"><?php esc_html_e( 'Aperçu wp-config.php', 'ct4gg' ); ?></a>
	</li>
	<li class="<?php echo esc_attr( 'tab-2' === $current_tab ? 'active' : '' ); ?>">
		<a href="#tab-2"><?php esc_html_e( 'Options', 'ct4gg' ); ?></a>
	</li>
	<li class="<?php echo esc_attr( 'tab-3' === $current_tab ? 'active' : '' ); ?>">
		<a href="#tab-3"><?php esc_html_e( 'Clés de salage', 'ct4gg' ); ?></a>
	</li>
	<li class="<?php echo esc_attr( 'tab-4' === $current_tab ? 'active' : '' ); ?>">
		<a href="#tab-4"><?php esc_html_e( 'Restaurer une sauvegarde', 'ct4gg' ); ?></a>
	</li>
</ul>
