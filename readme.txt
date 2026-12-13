=== ct4gg ===
Contributors: vanhoucke
Tags: customiser, homepage, htaccess, llms, wp-config
Requires at least: 7.1
Tested up to: 7.3
Requires PHP: 8.5
Stable tag: 1.7.0
License: GPLv2

Wordpress customiser tools for beginer and confirmed users.

== Description ==
> Wordpress customiser tools for beginer and confirmed users.

For complete details visit [ct4gg @ ginkgos.net](https://ginkgos.net/plugin/ct4gg/).

= Overview =
CT4GG is the Wordpress complementary tool which adds additional customiser options. It allows you to:

* Customiser Screen Login,
* Used "Classic" Widget settings screens,
* Managed the interval before displaying the administration email verification screen,
* Disable Jetpack for Automattic,
* Delete Wordpress logo in dashboard administration,
* Redirect to home page after logout,
* Hide login errors,
* No admin user to go back home,
* If the result of search return one post, display them,
* Force the minimum comment lenght,
* Hide meta generator (Wordpress Version),
* Display message on old post,
* Manage option in .htaccess file (caches and security).
* Build robots.txt, humans.txt and security.txt
* Build llms.txt (site description for Large Language Models, see llmstxt.org)
* Manage wp-config.php constants: debug/logs, salting keys, database, updates, cache, memory and more
* Salting keys: regeneration via the official WordPress API

= Please Note =
Adding an additional customization option to help us personalize our sites is a help for everyone. We all seek to hide or personalize options or displays; that's why your feedback is important to me. Thank you for helping me make WordPress the best blogging platform in the world.

= Disclaimer =
This plugin doesn't require technical knowledge or to be a web developer. The activation or the modification of an option is not definitive, the deactivation of the option or the deletion of the plugin allows a return to the standard.

= Active Contributors =
<li>[Franck VANHOUCKE](https://profiles.wordpress.org/vanhoucke/) (Development)</li>

== Screenshots ==

1. Logo,
2. Exemple of login screen,
3. Exemple of screenshot .htaccess file,
4. Exemple of screenshot robots.txt file,
5. Exemple of screenshot humans.txt file,
6. Exemple of screenshot security.txt file,
7. Example of restoration menu for htaccess files,
8. Exemple of screenshot llms.txt file.

== Frequently Asked Questions ==

= Installation Instructions =
1. Upload `ct4gg` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Click on the Ct4gg link from the main menu

The ct4gg requires php 7.4 or higher.

= Is this plugin compatible with WordPress multisite (MU)? =
ct4gg is multisite compatible, in case of problem contact me.

= wich options =
* Customiser Screen Login,
* Used "Classic" Widget settings screens,
* Managed the interval before displaying the administration email verification screen,
* Disable Jetpack for Automattic,
* Delete Wordpress logo in dashboard administration,
* Redirect to home page after logout,
* Hide login errors,
* No admin user to go back home,
* If the result of search return one post, display them,
* Force the minimum comment lenght,
* Hide meta generator (Wordpress Version),
* Display message on old post,
* Management of the .htaccess file:
    Disable display of directory contents
    Hide server information
    Protect .htaccess and .htpasswds files
    Enable Force download
    Enable cache expires
    Compressing static files
* Management robots.txt,
* Management humans.txt,
* Management security.txt,
* Management llms.txt,
* Social media sharing buttons,
* Management wp-config.php:
    Debug & logs (WP_DEBUG, WP_DEBUG_LOG, WP_DEBUG_DISPLAY, SCRIPT_DEBUG, SAVEQUERIES)
    Salting keys regeneration via WordPress API
    Database settings (DB_NAME, DB_USER, DB_HOST, table prefix)
    File edit/modifications lock (DISALLOW_FILE_EDIT, DISALLOW_FILE_MODS)
    Automatic updates control (WP_AUTO_UPDATE_CORE)
    Cache, cron, SSL, memory limits, post revisions, trash days
    Automatic timestamped backup before every write
    Backup restore and delete

= Can I use a shortcode to place the share buttons? =

Yes, it's [ct4gg_social]. You can place it into any editor. If the sharing buttons still don't show, there might be an issue with your theme.

Alternatively, you can place the followin into your codes: <?php echo do_shortcode('[ct4gg_social]'); ?>

= Apply changes in the file .htaccess =
1. Activate the settings in Dashboard menu and save them
2. go to the htaccess menu
3. you can modify the file if needed
4. click on "Update htaccess" button

= Apply changes in the file robots.txt =
1. Activate the settings in Dashboard menu and save them
2. go to the robots menu
3. you can modify the file if needed
4. click on "Update robots.txt" button

= Apply changes in the file humans.txt =
1. Activate the settings in Dashboard menu and save them
2. go to the humans menu
3. you can modify the file if needed
4. click on "Update humans.txt" button

= Apply changes in the file security.txt =
1. Activate the settings in Dashboard menu and save them
2. go to the security menu
3. you can modify the file if needed
4. click on "Update security.txt" button

= Apply changes in the file llms.txt =
1. Activate the settings in Dashboard menu (title, summary, details, sitemap, pages, posts, optional links) and save them
2. go to the llms menu
3. you can modify the generated file if needed
4. click on "Update llms.txt" button

The llms.txt file is a proposed standard ([llmstxt.org](https://llmstxt.org/)) that lets you describe your site in a Markdown file so that Large Language Models can read and understand it more easily.

= Apply changes to wp-config.php =
1. Go to the "WP Config" menu
2. In the "Options" tab, configure the desired constants and save the settings
3. Go back to the "Aperçu wp-config.php" tab
4. Click "Appliquer les options au wp-config.php" — a timestamped backup is created automatically before any write
5. To regenerate salting keys, use the "Clés de salage" tab and click the dedicated button (this logs out all users immediately)
6. To restore a previous version, use the "Restaurer une sauvegarde" tab

**Warning:** wp-config.php changes are applied directly to the file. Always ensure the file is writable and keep a manual backup before making critical changes (database credentials, salting keys).

= new features =
If you want a new feature, you can contact me by email at contact@ginkgos.net 

== Changelog ==

= 1.7.0 (2612-SFP1) =
*Release Date - 13 December 2026*

* Test up Wordpress 7.3-alpha-66007,
* New - Management of wp-config.php constants directly from the administration:
    - Debug & logs: WP_DEBUG, WP_DEBUG_LOG, WP_DEBUG_DISPLAY, SCRIPT_DEBUG, SAVEQUERIES,
    - Salting keys: regeneration via the official WordPress API (AUTH_KEY, SECURE_AUTH_KEY, LOGGED_IN_KEY, NONCE_KEY and their salts),
    - Database settings: DB_NAME, DB_USER, DB_HOST, $table_prefix,
    - Security: DISALLOW_FILE_EDIT, DISALLOW_FILE_MODS, FORCE_SSL_ADMIN,
    - Updates: AUTOMATIC_UPDATER_DISABLED, WP_AUTO_UPDATE_CORE,
    - Performance: WP_CACHE, DISABLE_WP_CRON, CONCATENATE_SCRIPTS, WP_MEMORY_LIMIT, WP_MAX_MEMORY_LIMIT,
    - Content: WP_POST_REVISIONS, EMPTY_TRASH_DAYS,
    - Automatic timestamped backup before every write,
    - Backup restore and delete from the administration interface.


See [changelog.txt](https://plugins.svn.wordpress.org/ct4gg/trunk/changelog.txt) for older changelog

== Upgrade Notice ==

Please contact me by email or through the contact form on the site [ginkgos.net] (https://ginkgos.net/). Please do not post on the forums.