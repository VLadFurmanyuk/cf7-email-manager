<?php

if (!defined('ABSPATH')) {
    exit; // Prevent direct access to the file
}

// Add a submenu page under Contact Form 7 for email settings
function arti_cf7_email_manager_add_submenu()
{
    add_submenu_page(
        'wpcf7', // Parent menu slug (Contact Form 7)
        __('CF7 Email Settings', 'email-manager-cf7'), // Page title
        __('Email Settings', 'email-manager-cf7'), // Menu title
        'manage_options', // Capability required to access the menu
        'email-manager-cf7', // Menu slug
        'arti_cf7_email_manager_settings_page' // Callback function to display the settings page
    );
}
add_action('admin_menu', 'arti_cf7_email_manager_add_submenu', 20);

// Function to display the email settings page
function arti_cf7_email_manager_settings_page()
{
    // Get all CF7 forms
    $forms_query = new WP_Query([
      'post_type'      => 'wpcf7_contact_form',
      'posts_per_page' => -1,
      'fields'         => 'ids', // Retrieve only form IDs
    ]);

    $forms = $forms_query->posts;
    ?>

<div class="wrap">
  <div class="contact-form-editor-panel">
    <div class="contact-form-editor-box-mail">
      <h1><?php esc_html_e('Email Settings for Contact Form 7', 'email-manager-cf7'); ?></h1>
      <form method="post" action="">
        <?php wp_nonce_field('arti_cf7_email_manager_action', 'arti_cf7_email_manager_nonce'); ?>

        <!-- Global Email Section -->
        <h2><?php esc_html_e('Global Email', 'email-manager-cf7'); ?></h2>
        <fieldset>
          <table class="form-table">
            <tr>
              <th scope="row"><label
                  for="arti_cf7_global_email"><?php esc_html_e('Email for all forms', 'email-manager-cf7'); ?></label>
              </th>
              <td>
                <input type="email" name="arti_cf7_global_email" class="large-text code">
                <p class="description">
                  <?php esc_html_e('This email will be added to all CF7 forms and the field will be cleared after saving.', 'email-manager-cf7'); ?>
                </p>
              </td>
            </tr>
          </table>

          <!-- Remove Email Section -->
          <h2><?php esc_html_e('Email to Remove', 'email-manager-cf7'); ?></h2>
          <table class="form-table">
            <tr>
              <th scope="row"><label
                  for="arti_cf7_remove_email"><?php esc_html_e('Email to remove from all forms', 'email-manager-cf7'); ?></label>
              </th>
              <td>
                <input type="email" name="arti_cf7_remove_email" class="large-text code">
                <p class="description">
                  <?php esc_html_e('If this email exists in forms, it will be removed after saving.', 'email-manager-cf7'); ?>
                </p>
              </td>
            </tr>
          </table>

          <!-- Individual Form Email Settings -->
          <h2><?php esc_html_e('Emails for each form', 'email-manager-cf7'); ?></h2>
          <table class="form-table">
            <tbody>
              <?php foreach ($forms as $form_id): 
                $form_object = wpcf7_contact_form($form_id);
                $mail_config = $form_object->prop('mail');
                $current_emails = isset($mail_config['recipient']) ? $mail_config['recipient'] : '';
            ?>
              <tr>
                <th scope="row"><label for="arti_cf7_email_<?php echo esc_attr($form_id); ?>">
                    <?php echo esc_html(get_the_title($form_id)); ?>
                  </label></th>
                <td>
                  <input type="text" name="arti_cf7_email[<?php echo esc_attr($form_id); ?>]"
                    id="arti_cf7_email_<?php echo esc_attr($form_id); ?>"
                    value="<?php echo esc_attr($current_emails); ?>" class="large-text code">
                  <p class="description">
                    <?php esc_html_e('Enter email addresses separated by commas.', 'email-manager-cf7'); ?></p>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </fieldset>
        <?php submit_button(__('Update Email Addresses', 'email-manager-cf7'), 'primary', 'arti_cf7_email_update'); ?>
      </form>
    </div>
  </div>
</div>
<?php
}