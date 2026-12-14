<?php

declare(strict_types=1);

namespace App\Mail;

use App\Mail\exception\MailTemplateException;

/**
 * Charge des templates de mail (sujet + corps) depuis un fichier JSON
 * et en remplace les placeholders `{{cle}}` par des valeurs fournies
 * par l'appelant.
 *
 * Volontairement générique (aucune notion de devis, d'option ou de
 * personne ici) : réutilisable pour tout autre module ayant besoin
 * d'envoyer des mails avec un contenu éditable sans toucher au code
 * PHP (ex. un futur module contact).
 */
final class MailTemplateRenderer
{
    public function __construct(private readonly string $templatesFile)
    {
    }

    /**
     * Rend le template identifié par $templateKey : remplace, dans son
     * `subject` et son `body`, chaque occurrence de `{{cle}}` par
     * $placeholders['cle'] (les clés absentes de $placeholders ne sont
     * simplement pas remplacées).
     *
     * @param array<string,string> $placeholders
     * @return array{subject: string, body: string}
     *
     * @throws MailTemplateException Si le fichier est introuvable/illisible,
     *                                si son contenu n'est pas un JSON valide,
     *                                ou si le template demandé est absent ou
     *                                incomplet (subject/body manquant).
     */
    public function render(string $templateKey, array $placeholders): array
    {
        $templates = $this->loadTemplates();

        if (!isset($templates[$templateKey]) || !is_array($templates[$templateKey])) {
            throw new MailTemplateException(sprintf(
                'Template de mail "%s" introuvable dans %s.',
                $templateKey,
                $this->templatesFile
            ));
        }

        $template = $templates[$templateKey];

        if (!isset($template['subject'], $template['body'])
            || !is_string($template['subject'])
            || !is_string($template['body'])
        ) {
            throw new MailTemplateException(sprintf(
                'Le template de mail "%s" doit définir "subject" et "body" (dans %s).',
                $templateKey,
                $this->templatesFile
            ));
        }

        return [
            'subject' => $this->substitute($template['subject'], $placeholders),
            'body' => $this->substitute($template['body'], $placeholders),
        ];
    }

    /**
     * @return array<string,mixed>
     */
    private function loadTemplates(): array
    {
        if (!is_file($this->templatesFile) || !is_readable($this->templatesFile)) {
            throw new MailTemplateException(sprintf(
                'Fichier de templates de mail introuvable ou illisible : %s',
                $this->templatesFile
            ));
        }

        $json = file_get_contents($this->templatesFile);

        if ($json === false) {
            throw new MailTemplateException(sprintf(
                'Impossible de lire le fichier de templates de mail : %s',
                $this->templatesFile
            ));
        }

        $decoded = json_decode($json, true);

        if (!is_array($decoded)) {
            throw new MailTemplateException(sprintf(
                'Le fichier de templates de mail "%s" ne contient pas un JSON valide.',
                $this->templatesFile
            ));
        }

        return $decoded;
    }

    /**
     * @param array<string,string> $placeholders
     */
    private function substitute(string $text, array $placeholders): string
    {
        $search = array_map(
            static fn (string $key): string => '{{' . $key . '}}',
            array_keys($placeholders)
        );

        return str_replace($search, array_values($placeholders), $text);
    }
}
