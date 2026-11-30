<?php
/**
 * Server-side render template for Wolf Contact block.
 *
 * @var array $attributes Block attributes.
 */

if (! defined('ABSPATH')) {
    exit;
}

$recipient = isset($attributes['recipientEmail']) ? sanitize_email((string) $attributes['recipientEmail']) : '';
if (! is_email($recipient)) {
    $recipient = sanitize_email((string) get_option('admin_email'));
}

$title = isset($attributes['title']) ? sanitize_text_field((string) $attributes['title']) : __('Contactez-nous', 'wolf-contact');
$button_label = isset($attributes['buttonLabel']) ? sanitize_text_field((string) $attributes['buttonLabel']) : __('Envoyer', 'wolf-contact');
?>
<section class="wolf-contact-block" data-recipient="<?php echo esc_attr($recipient); ?>">
    <h3 class="wolf-contact-title"><?php echo esc_html($title); ?></h3>
    <form class="wolf-contact-form" novalidate>
        <label>
            <span><?php esc_html_e('Nom', 'wolf-contact'); ?></span>
            <input type="text" name="name" required maxlength="100" />
        </label>
        <label>
            <span><?php esc_html_e('Email', 'wolf-contact'); ?></span>
            <input type="email" name="email" required maxlength="150" />
        </label>
        <label>
            <span><?php esc_html_e('Message', 'wolf-contact'); ?></span>
            <textarea name="message" rows="5" required maxlength="3000"></textarea>
        </label>
        <input type="text" name="website" class="wolf-contact-honeypot" tabindex="-1" autocomplete="off" />
        <input type="hidden" name="recipient" value="<?php echo esc_attr($recipient); ?>" />
        <input type="hidden" name="recipient_signature" value="<?php echo esc_attr(wolf_contact_sign_recipient($recipient)); ?>" />
        <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('wolf_contact_send')); ?>" />
        <input type="hidden" name="ajaxUrl" value="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" />
        <button type="submit" class="wolf-contact-submit"><?php echo esc_html($button_label); ?></button>
        <p class="wolf-contact-feedback" aria-live="polite"></p>
    </form>
</section>
