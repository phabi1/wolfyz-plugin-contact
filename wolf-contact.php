<?php
/**
 * Plugin Name: Wolf Contact Block
 * Description: Adds a Wolf Contact block with a frontend form that sends an email.
 * Version: 1.0.0
 * Author: Wolfyz
 * Text Domain: wolf-contact
 */

if (! defined('ABSPATH')) {
    exit;
}

function wolf_contact_register_block(): void
{
    register_block_type(__DIR__ . '/block.json');
}
add_action('init', 'wolf_contact_register_block');

function wolf_contact_send_mail(): void
{
    $nonce = isset($_POST['nonce']) ? sanitize_text_field((string) $_POST['nonce']) : '';
    if (! wp_verify_nonce($nonce, 'wolf_contact_send')) {
        wp_send_json_error(['message' => __('Requete invalide.', 'wolf-contact')], 403);
    }

    $honeypot = isset($_POST['website']) ? sanitize_text_field((string) $_POST['website']) : '';
    if ($honeypot !== '') {
        wp_send_json_error(['message' => __('Requete invalide.', 'wolf-contact')], 400);
    }

    $name = isset($_POST['name']) ? sanitize_text_field((string) $_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize_email((string) $_POST['email']) : '';
    $message = isset($_POST['message']) ? wp_kses_post((string) $_POST['message']) : '';
    $recipient = isset($_POST['recipient']) ? sanitize_email((string) $_POST['recipient']) : '';

    if ($name === '' || ! is_email($email) || trim($message) === '') {
        wp_send_json_error(['message' => __('Veuillez remplir tous les champs correctement.', 'wolf-contact')], 422);
    }

    if (! is_email($recipient)) {
        $recipient = sanitize_email((string) get_option('admin_email'));
    }

    $subject = sprintf(__('Nouveau message de %s', 'wolf-contact'), $name);
    $body = "Nom: {$name}\n";
    $body .= "Email: {$email}\n\n";
    $body .= "Message:\n{$message}\n";

    $headers = [
        'Reply-To: ' . $name . ' <' . $email . '>',
        'Content-Type: text/plain; charset=UTF-8',
    ];

    $sent = wp_mail($recipient, $subject, $body, $headers);

    if (! $sent) {
        wp_send_json_error(['message' => __('Envoi impossible pour le moment.', 'wolf-contact')], 500);
    }

    $ack_subject = __('Nous avons bien recu votre message', 'wolf-contact');
    $ack_body = sprintf(
        __('Bonjour %1$s,\n\nMerci pour votre message. Notre equipe vous repondra rapidement.\n\nRecapitulatif:\n%2$s\n\nA bientot,\nAssociation Wolfyz', 'wolf-contact'),
        $name,
        wp_strip_all_tags($message)
    );

    $ack_headers = [
        'Content-Type: text/plain; charset=UTF-8',
    ];

    // The acknowledgment is best-effort and should not block the main form submission.
    wp_mail($email, $ack_subject, $ack_body, $ack_headers);

    wp_send_json_success(['message' => __('Message envoye avec succes.', 'wolf-contact')]);
}
add_action('wp_ajax_wolf_contact_send', 'wolf_contact_send_mail');
add_action('wp_ajax_nopriv_wolf_contact_send', 'wolf_contact_send_mail');
