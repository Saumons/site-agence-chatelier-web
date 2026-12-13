<?php

declare(strict_types=1);

namespace App\Mail\exception;

use RuntimeException;

/**
 * Levée quand un template de mail ne peut pas être chargé ou rendu :
 * fichier introuvable/illisible, JSON invalide, clé de template
 * absente, ou template mal formé (subject/body manquant).
 */
final class MailTemplateException extends RuntimeException
{
}
