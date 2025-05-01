=== Email Manager for Contact Form 7 ===
Contributors:      artilab
Tags: contact form 7, Email Manager, cf7, cf7 recipient manager
Requires at least: 5.0
Tested up to:      6.8
Requires PHP:      7.4
Stable tag:        1.0.1
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

**Email Manager for Contact Form 7** is a WordPress plugin that allows you to manage email recipients for forms from a single settings page.

== Description ==

Features:
- Add a global email that applies to all forms.
- Remove a specific email from all forms.
- Edit email recipients for each form individually.
- Ensure all changes are applied instantly without manual updates in each form.

This plugin simplifies email management in CF7, making it easy to add, remove, and update email recipients for multiple forms at once.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/email-manager-cf7` directory or install it directly from the WordPress Plugin Repository.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to "Contact > Email Settings" in the WordPress admin panel to configure the email addresses.

== Frequently Asked Questions ==

= How does this plugin modify Contact Form 7 emails? =
The plugin updates the `recipient` field in the CF7 mail settings for each form based on the inputs from the settings page.

= Can I add multiple email addresses? =
Yes, you can add multiple email addresses separated by commas.

= Will this plugin work with other CF7 add-ons? =
The plugin modifies the core mail recipient settings of CF7, so it should work fine with most add-ons. However, it’s recommended to test for compatibility.

== Changelog ==

= 1.0.1 =
* Tested compatibility with WordPress 6.8 *

= 1.0.0 =
* Initial release with global email addition, email removal, and per-form email editing features.

== Upgrade Notice ==

= 1.0.0 =
This is the first version of the plugin. Please report any issues or suggestions for improvement.

== Screenshots ==

1. **Settings Page**  
   Displays the settings interface where admins can manage email addresses for all CF7 forms.
