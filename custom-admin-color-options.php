<?php
/*
Plugin Name: Custom Admin Color Options
Description: Adds color scheme options to the WordPress admin bar on all wp-admin pages with live preview.
Version: 0.422.0
Author: Shane Rounce
Text Domain: ace-custom-environment
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'includes/class-admin-color-options.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-color-scheme-manager.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-day-night-manager.php';

new CustomAdminColorOptions();
