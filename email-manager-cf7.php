<?php
/**
 * Plugin Name: Email Manager for Contact Form 7
 * Description: An addon for Contact Form 7 that allows managing email recipients with custom settings.
 * Version: 1.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Author: Artilab
 * Author URI: https://artilab.pro/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: email-manager-cf7
 * Domain Path: /languages/
 * Tags: contact form 7, Email Manager, cf7, cf7 addon, cf7 recipient manager
 */


if (!defined('ABSPATH')) {
    exit;
}

define('ARTI_CF7_EMAIL_MANAGER_PLUGIN', __FILE__);
define('ARTI_CF7_EMAIL_MANAGER_PATH', plugin_dir_path(__FILE__));

/**
 * Check CF7 dependency on plugin activation.
 */
function arti_cf7_email_manager_check_dependency()
{
    if (!function_exists('wpcf7')) {
        deactivate_plugins(plugin_basename(ARTI_CF7_EMAIL_MANAGER_PLUGIN));
        wp_die(
            esc_html__('Email Manager for Contact Form 7 requires Contact Form 7 to be installed and active.', 'email-manager-cf7'),
            esc_html__('Plugin Activation Error', 'email-manager-cf7'),
            ['back_link' => true]
        );
    }
}
register_activation_hook(ARTI_CF7_EMAIL_MANAGER_PLUGIN, 'arti_cf7_email_manager_check_dependency');

/**
 * Show admin notice if CF7 is not active.
 */
function arti_cf7_email_manager_admin_notice()
{
    if (!function_exists('wpcf7')) {
        echo '<div class="notice notice-error"><p>';
        echo esc_html__('Email Manager for Contact Form 7 requires Contact Form 7. Please install and activate it.', 'email-manager-cf7');

        if (current_user_can('install_plugins')) {
            echo ' <a href="' . esc_url(admin_url('plugin-install.php?s=Contact%20Form%207&tab=search&type=term')) . '">';
            echo esc_html__('Install Contact Form 7', 'email-manager-cf7') . '</a>.';
        }

        echo '</p></div>';
    }
}
add_action('admin_notices', 'arti_cf7_email_manager_admin_notice');

/**
 * Load plugin files only if CF7 is active.
 */
function arti_cf7_email_manager_init()
{
    if (!function_exists('wpcf7')) {
        return;
    }

    require_once ARTI_CF7_EMAIL_MANAGER_PATH . 'includes/admin-page.php';
    require_once ARTI_CF7_EMAIL_MANAGER_PATH . 'includes/settings-handler.php';
}
add_action('plugins_loaded', 'arti_cf7_email_manager_init');

/**
 * Load plugin text domain for translations.
 */
function arti_cf7_email_manager_load_textdomain()
{
    load_plugin_textdomain('email-manager-cf7', false, dirname(plugin_basename(ARTI_CF7_EMAIL_MANAGER_PLUGIN)) . '/languages/');
}
add_action('init', 'arti_cf7_email_manager_load_textdomain', 5);