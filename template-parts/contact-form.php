<?php
declare(strict_types=1);
?>

<div class="contact-form-wrapper">
<?php

$status = $_GET['contact_status'] ?? '';

$success       = $status === 'success';
$error         = $status === 'error';
$invalid_email = $status === 'invalid_email';
$empty         = $status === 'empty';

if ($success) : ?>
    <div class="contact-feedback contact-feedback--success">
        Votre message a bien été envoyé.
    </div>
<?php elseif ($empty) : ?>
    <div class="contact-feedback contact-feedback--error">
        Merci de remplir tous les champs.
    </div>
<?php elseif ($invalid_email) : ?>
    <div class="contact-feedback contact-feedback--error">
        L’adresse email saisie est invalide.
    </div>
<?php elseif ($error) : ?>
    <div class="contact-feedback contact-feedback--error">
        Une erreur est survenue lors de l’envoi du message.
    </div>
<?php endif; ?>

    <form class="contact-form" method="post" action="">
        <?php wp_nonce_field('lhde_contact_form_action', 'lhde_contact_form_nonce'); ?>

        <div class="form-row">
            <label for="contact_name">Nom</label>
            <input
                type="text"
                id="contact_name"
                name="contact_name"
                required
            >
        </div>

        <div class="form-row">
            <label for="contact_email">Email</label>
            <input
                type="email"
                id="contact_email"
                name="contact_email"
                required
            >
        </div>

        <div class="form-row">
            <label for="contact_subject">Sujet</label>
            <input
                type="text"
                id="contact_subject"
                name="contact_subject"
                required
            >
        </div>

        <div class="form-row">
            <label for="contact_message">Message</label>
            <textarea
                id="contact_message"
                name="contact_message"
                rows="6"
                required
            ></textarea>
        </div>

        <button type="submit" name="contact_submit" class="btn btn-primary">
            Envoyer
        </button>
    </form>
</div>