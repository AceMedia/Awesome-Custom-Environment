=== Custom Admin Color Options ===
Contributors: shanerounce
Tags: admin, colour scheme, dashboard, customisation, branding
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.422.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds color scheme options to the WordPress admin bar on all wp-admin pages with live preview.

== Description ==

Awesome Custom Environment (ACE) offers a powerful, intuitive way to customise the WordPress admin dashboard's colour palette and theme settings. It includes day and night modes, colour customisation of the admin bar, live preview, and a React-based UI for creating and saving custom colour schemes.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the zip from Plugins > Add New.
2. Activate it through the Plugins screen.
3. Configure it from the plugin's settings screen where one exists.

== Frequently Asked Questions ==

= Where do I report a bug or ask for a feature? =

Open an issue on the plugin's GitHub repository.

== Changelog ==

= 0.422.0 =
* The text domain is now ace-custom-environment, matching the plugin slug and release folder, as WordPress.org expects. There were no translation files, so nothing changes for existing sites.

= 0.421.0 =
* The release ZIP unpacks into ace-custom-environment, the folder its earlier releases used, so uploading it upgrades the plugin in place.
* Palette CSS only accepts class-name characters in palette names and colour characters in colours, and is printed through wp_kses.
* Plugin Check clean-up: direct file access guard and a UTC clock call that gives the same hour as before. Tested up to WordPress 7.2.

= 0.420.0 =
* Initial public release.
