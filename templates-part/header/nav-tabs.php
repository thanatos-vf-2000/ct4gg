<?php
/**
 * Template Nav tabs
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
?>  
<div>
	<ul class="nav ct4gg-nav-tabs-graph">
		<li class="<?php echo esc_html( ( ( isset( $_POST['tab'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tab'] ) ), 'tab-my-nonce' ) && 'tab-1' === sanitize_text_field( wp_unslash( $_POST['tab'] ) ) ) || ! isset( $_POST['tab'] ) ) ? 'active' : '' ); ?>"><a href="#tab-1"><?php esc_html_e( 'Security headers', 'ct4gg' ); ?></a></li>
		<li class="<?php echo esc_html( ( isset( $_POST['tab'] ) && 'tab-2' === sanitize_text_field( wp_unslash( $_POST['tab'] ) ) ) ? 'active' : '' ); ?>"><a href="#tab-2"><?php esc_html_e( 'Information headers', 'ct4gg' ); ?></a></li>
		<li class="<?php echo esc_html( ( isset( $_POST['tab'] ) && 'tab-3' === sanitize_text_field( wp_unslash( $_POST['tab'] ) ) ) ? 'active' : '' ); ?>"><a href="#tab-3"><?php esc_html_e( 'Cache headers', 'ct4gg' ); ?></a></li>
	</ul>
</div>
