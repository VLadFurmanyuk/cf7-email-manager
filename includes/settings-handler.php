<?php
if (!defined('ABSPATH')) {
    exit;
}

function emancf7_sanitize_post_data($data) {
    $sanitized_data = [];
    
    foreach ($data as $key => $value) {
        // Sanitize based on type
        if (is_array($value)) {
            // Recursively sanitize arrays
            $sanitized_data[$key] = emancf7_sanitize_post_data($value);
        } elseif (strpos($key, 'email') !== false) {
            // Email fields
            $sanitized_data[$key] = sanitize_email($value);
        } elseif (is_numeric($value)) {
            // Numeric values
            $sanitized_data[$key] = intval($value);
        } else {
            // Default to sanitize_text_field for everything else
            $sanitized_data[$key] = sanitize_text_field($value);
        }
    }
    
    return $sanitized_data;
}



// Handle saving settings for individual forms
function emancf7_email_manager_handle_form_submission() {
    if (
        isset($_SERVER['REQUEST_METHOD']) && 'POST' === $_SERVER['REQUEST_METHOD']
        && isset($_POST['emancf7_email_update'])
    ) {
        // Verify nonce for security
        if (
            !isset($_POST['emancf7_email_manager_nonce'])
            || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['emancf7_email_manager_nonce'])), 'emancf7_email_manager_action')
        ) {
            wp_die(esc_html__('Security check failed.', 'email-manager-cf7'));
        }

        // Retrieve all Contact Form 7 forms
        $forms_query = new WP_Query([
            'post_type'      => 'wpcf7_contact_form',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        ]);
        $forms = $forms_query->posts;

        // Get global email and email to remove from request
        $global_email = isset($_POST['emancf7_global_email'])
            ? sanitize_email(wp_unslash($_POST['emancf7_global_email']))
            : '';
        $remove_email = isset($_POST['emancf7_remove_email'])
            ? sanitize_email(wp_unslash($_POST['emancf7_remove_email']))
            : '';

        // Sanitize form emails
        $form_emails_sanitized = [];

        // Use WordPress's sanitize_post() function to get all post data safely
        
        $safe_post_data = emancf7_sanitize_post_data(wp_unslash($_POST));

        // Check if our form data exists and is an array
        if (isset($safe_post_data['emancf7_email']) && is_array($safe_post_data['emancf7_email'])) {
            // Process each item
            foreach ($safe_post_data['emancf7_email'] as $form_id => $emails) {
                // Sanitize form ID (already unslashed)
                $sanitized_form_id = sanitize_text_field($form_id);
                
                // Sanitize emails (already unslashed)
                $sanitized_emails = sanitize_text_field($emails);
                
                // Add to sanitized array
                $form_emails_sanitized[$sanitized_form_id] = $sanitized_emails;
            }
        }

        // Loop through all forms
        foreach ($forms as $form_id) {
            $form_object = wpcf7_contact_form($form_id);
            
            if (!$form_object) {
                continue;
            }

            // Retrieve current email settings
            $mail_config = $form_object->prop('mail');
            
            if (!is_array($mail_config)) {
                continue;
            }

            $current_emails = isset($mail_config['recipient'])
                ? explode(',', $mail_config['recipient'])
                : [];
            
            // Trim whitespace from emails
            $current_emails = array_map('trim', $current_emails);

            // Update emails for the specific form
            if (isset($form_emails_sanitized[$form_id])) {
                $new_emails_str = $form_emails_sanitized[$form_id];

                // Convert string to array, trim, and sanitize emails
                $new_emails = array_map('trim', explode(',', $new_emails_str));
                $new_emails = array_filter(array_map('sanitize_email', $new_emails)); // Remove empty values

                // Replace current emails with new ones
                $current_emails = $new_emails;
            }

            // Add global email if it does not exist
            if (!empty($global_email) && !in_array($global_email, $current_emails, true)) {
                $current_emails[] = $global_email;
            }

            // Remove email if it exists
            if (!empty($remove_email)) {
                $current_emails = array_filter($current_emails, function($email) use ($remove_email) {
                    return $email !== $remove_email;
                });
            }

            // Remove duplicates
            $current_emails = array_unique($current_emails);

            // Convert email array back to a comma-separated string
            $mail_config['recipient'] = implode(', ', $current_emails);

            // Update form mail properties
            $form_object->set_properties(['mail' => $mail_config]);

            // Save form settings
            $form_object->save();
        }

        // Redirect back to the settings page
        if (isset($_SERVER['HTTP_REFERER'])) {
            $referer = esc_url_raw(wp_unslash($_SERVER['HTTP_REFERER']));
            wp_redirect(add_query_arg(['updated' => 'true'], $referer));
            exit;
        } else {
            wp_redirect(home_url());
            exit;
        }
    }
}
add_action('admin_init', 'emancf7_email_manager_handle_form_submission');