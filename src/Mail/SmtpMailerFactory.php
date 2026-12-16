<?php

declare(strict_types=1);

namespace App\Mail;

use PHPMailer\PHPMailer\PHPMailer;

/**
 * Construit un PHPMailer configuré pour le serveur SMTP du projet
 * (voir .env : MAIL_HOST, MAIL_USERNAME, MAIL_PASSWORD, MAIL_PORT).
 * From/To/Subject/Body restent à la charge de chaque appelant.
 *
 * Partagée entre DevisFormHandler et ContactFormHandler : la
 * configuration SMTP ne dépend d'aucune règle métier propre à l'un
 * ou l'autre formulaire.
 */
final class SmtpMailerFactory
{
    public static function create(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $_ENV['MAIL_HOST'] ?? '';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'] ?? '';
        $mail->Password = $_ENV['MAIL_PASSWORD'] ?? '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int)($_ENV['MAIL_PORT'] ?? 587);
        // Sans ça, PHPMailer envoie en ISO-8859-1 par défaut alors que
        // nos templates (resources/mail/*.json) sont en UTF-8 : les
        // accents seraient mal interprétés par le client mail du
        // destinataire ("reçu" -> "reÃ§u").
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->isHTML(true);

        return $mail;
    }
}
