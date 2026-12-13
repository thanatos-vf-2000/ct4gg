<?php
/**
 * Options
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
 * @since     1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'admin_del_logo_wp'                      => false,
	'classic_widgets'                        => false,
	'admin_email_check_interval'             => true,
	'admin_email_check_interval_val'         => '6',
	'admin_email_check_interval_type'        => 'MONTH_IN_SECONDS',
	'disable_jetpack_Automattic'             => true,
	'login_screen_v2'                        => false,
	'login_screen_logo_enable'               => false,
	'login_screen_logo'                      => '/wp-admin/images/wordpress-logo.svg?ver=20131107',
	'login_screen_background_enable'         => false,
	'login_screen_background_img'            => CT4GG_URL . '/assets/img/page-bg-1.jpg',
	'login_screen_background_color'          => '#ce9e27',
	'login_screen_link_color'                => '#ce9e27',
	'login_screen_text_color'                => '#ce9e27',
	'login_screen_btn_color'                 => '#ce9e27',
	'login_screen_form_bg_color'             => '#5c5c5c',
	'login_redirect_after_logout'            => false,
	'login_hide_login_errors'                => false,
	'login_no_admin_to_home'                 => false,
	'post_search_1_redirect_to_post'         => false,
	'post_minimal_comment_length'            => 20,
	'post_hide_meta_generator'               => false,
	'post_old_post_notice'                   => 60,
	'htaccess_disable_show_directory'        => false,
	'htaccess_hide_server_information'       => false,
	'htaccess_protect_files_ht'              => false,
	'htaccess_force_download_enable'         => false,
	'htaccess_force_download'                => '',
	'htaccess_enable_cache'                  => false,
	'htaccess_enable_compress_statics_files' => false,
	'robots_sitemap'                         => false,
	'robots_wordpress'                       => false,
	'robots_crawl_chatgpt'                   => false,
	'robots_crawl_chatgpt_user'              => false,
	'llms_title'                             => '',
	'llms_summary'                           => '',
	'llms_details'                           => '',
	'llms_sitemap'                           => false,
	'llms_pages'                             => false,
	'llms_posts'                             => false,
	'llms_posts_number'                      => 10,
	'llms_optional'                          => '',
	'humans_team'                            => 'Founder: Dupont DUPOND
Contact: dupont.dupond [at] exemple.com
From: Paris, France
',
	'humans_thanks'                          => 'Host: 
Twitter: 
Contact: 
From: ',
	'humans_site'                            => 'Last update: 2021/11/14
Language: French
Doctype: HTML5
IDE: Coda 2
Standards: HTML5, CSS3
Components: jQuery, PHP
Software: WordPress',
	'login_slugs_login'                      => 'login',
	'login_slugs_logout'                     => 'logout',
	'login_slugs_register'                   => 'register',
	'login_slugs_lostpassword'               => 'lostpassword',
	'login_slugs_resetpass'                  => 'resetpass',
	'login_slugs_postpass'                   => 'postpass',
	'socialbuttons_activated'                => false,
	'socialbuttons_txt'                      => false,
	'socialbuttons_twitter'                  => true,
	'socialbuttons_facebook'                 => true,
	'socialbuttons_whatsapp'                 => true,
	'socialbuttons_pinterest'                => true,
	'socialbuttons_linkedin'                 => true,
	'socialbuttons_buffer'                   => true,
	'socialbuttons_email'                    => true,
	'security_contact'                       => 'dupont.dupond [at] exemple.com',
	'security_expires_date'                  => '2024-02-01',
	'security_expires_time'                  => '12:00',
	'security_encryption'                    => 'None',
	'security_acknowledgments'               => 'https://example.com/hall-of-fame.html',
	'security_preferred_languages'           => 'fr, en',
	'security_canonical'                     => 'https://example.com/security.txt',
	'security_policy'                        => 'None',
	'security_hiring'                        => 'None',
	'header_sec'                             => true,
	'header_info'                            => true,
	'header_cache'                           => true,

	// =========================================================================
	// WP-CONFIG — valeurs par défaut (ne modifient pas wp-config.php tant que
	// l'utilisateur n'a pas cliqué "Appliquer").
	// =========================================================================
	// Logs & Debug
	'wpconfig_debug_enable'                  => false,
	'wpconfig_debug_log'                     => false,
	'wpconfig_debug_display'                 => false,
	'wpconfig_script_debug'                  => false,
	'wpconfig_savequeries'                   => false,
	// Clés de salage (info uniquement)
	'wpconfig_salts_info'                    => false,
	// Base de données
	'wpconfig_db_name'                       => '',
	'wpconfig_db_user'                       => '',
	'wpconfig_db_host'                       => 'localhost',
	'wpconfig_table_prefix'                  => '',
	// Options avancées
	'wpconfig_disallow_file_edit'            => false,
	'wpconfig_disallow_file_mods'            => false,
	'wpconfig_automatic_updater_disabled'    => false,
	'wpconfig_wp_auto_update_core'           => 'minor',
	'wpconfig_wp_cache'                      => false,
	'wpconfig_wpcron_disable'                => false,
	'wpconfig_concatenate_scripts'           => false,
	'wpconfig_force_ssl_admin'               => false,
	'wpconfig_wp_memory_limit'               => '256M',
	'wpconfig_wp_max_memory_limit'           => '512M',
	'wpconfig_wp_post_revisions'             => '5',
	'wpconfig_empty_trash_days'              => '30',
);
