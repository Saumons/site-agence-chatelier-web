<?php

namespace App\Forms;

use App\BDD\DbManager;
use App\BDD\entity\ContactFormEntity;
use App\BDD\entity\PersonneEntity;
use App\Forms\exception\FormValidationException;
use App\Mail\exception\MailTemplateException;
use App\Mail\MailTemplateRenderer;
use App\Mail\SmtpMailerFactory;
use InvalidArgumentException;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class ContactFormHandler
{
    public function __construct(private readonly DbManager $dbManager)
    {
    }

    /**
     * @throws InvalidArgumentException Méthode HTTP invalide.
     * @throws FormValidationException Une ou plusieurs erreurs de
     *                                   validation du formulaire, ou
     *                                   l'accusé de réception client n'a
     *                                   pas pu être envoyé (voir
     *                                   sendClientAcknowledgement()) :
     *                                   même comportement bloquant que
     *                                   DevisFormHandler, pour les mêmes
     *                                   raisons.
     */
    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new InvalidArgumentException(
                'Méthode HTTP invalide.'
            );
        }

        ['data' => $contactData, 'errors' => $contactErrors] = (new ContactInfoExtractor())->extract();
        ['data' => $messageData, 'errors' => $messageErrors] = $this->extractMessageData();

        $errors = $messageErrors + $contactErrors;

        if (!empty($errors)) {
            throw new FormValidationException($errors);
        }

        $personne = new PersonneEntity(
            mail: $contactData['email'],
            nom: $contactData['estMorale']
                ? $contactData['companyName']
                : $contactData['lastname'],
            prenom: $contactData['estMorale'] ? null : $contactData['firstname'],
            tel: $contactData['phone'],
            estMorale: $contactData['estMorale']
        );

        $contactForm = new ContactFormEntity(
            objet: $messageData['objet'],
            message: $messageData['message'],
            personne: $personne
        );

        $mailAddress = $_ENV['MAIL_ADDRESS'] ?? '';
        $renderer = new MailTemplateRenderer(__DIR__ . '/../../resources/mail/contact-emails.json');

        // Même raisonnement que pour le devis : l'accusé de réception
        // part AVANT toute écriture en base. S'il échoue, on bloque
        // toute la demande plutôt que d'enregistrer un message dont
        // l'expéditeur n'aura jamais la confirmation.
        $acknowledgementSent = $this->sendClientAcknowledgement(
            $mailAddress,
            $contactData['email'],
            $renderer,
            $this->buildAcknowledgementPlaceholders($contactForm)
        );

        if (!$acknowledgementSent) {
            throw new FormValidationException([
                'email' => "Il y a eu un problème avec l'envoi à cette adresse e-mail. "
                    . 'Vérifiez qu\'elle est correcte, ou réessayez plus tard.',
            ]);
        }

        $idContact = $this->dbManager->insertContactForm($contactForm);

        // Notification interne : best-effort, loguée. Le message est
        // déjà enregistré et confirmé à l'expéditeur, un échec ici est
        // un souci opérationnel interne (logs), pas une raison de
        // bloquer l'expéditeur.
        $this->sendInternalNotification(
            $mailAddress,
            $contactData['email'],
            $renderer,
            $this->buildInternalNotificationPlaceholders($contactData, $contactForm, $idContact)
        );
    }

    /**
     * @return array{data: array<string,string>, errors: array<string,string>}
     */
    private function extractMessageData(): array
    {
        $errors = [];
        $data = ['objet' => '', 'message' => ''];

        $objet = isset($_POST['objet']) ? trim((string)$_POST['objet']) : '';

        if ($objet === '') {
            $errors['objet'] = "L'objet est obligatoire.";
        } elseif (mb_strlen($objet) > 75) {
            $errors['objet'] = "L'objet est trop long (75 caractères maximum).";
        } else {
            $data['objet'] = $objet;
        }

        $message = isset($_POST['message']) ? trim((string)$_POST['message']) : '';

        if ($message === '') {
            $errors['message'] = 'Le message est obligatoire.';
        } elseif (mb_strlen($message) > 2000) {
            $errors['message'] = 'Le message est trop long (2000 caractères maximum).';
        } else {
            $data['message'] = $message;
        }

        return ['data' => $data, 'errors' => $errors];
    }

    #region MAIL

    /**
     * @return array<string,string>
     */
    private function buildAcknowledgementPlaceholders(ContactFormEntity $contactForm): array
    {
        return [
            'objet' => htmlspecialchars($contactForm->getObjet()),
        ];
    }

    /**
     * @param array<string,mixed> $contactData
     * @return array<string,string>
     */
    private function buildInternalNotificationPlaceholders(
        array $contactData,
        ContactFormEntity $contactForm,
        int $idContact
    ): array {
        $personne = $contactForm->getPersonne();

        $contactSummary = $personne->isEstMorale()
            ? $personne->getNom()
            : trim($personne->getPrenom() . ' ' . $personne->getNom());

        $phoneLine = $personne->getFormattedTel() !== null
            ? sprintf(' — Tél. : %s', htmlspecialchars($personne->getFormattedTel()))
            : '';

        return [
            'contact_id' => (string)$idContact,
            'contact_summary' => htmlspecialchars($contactSummary),
            'client_email' => htmlspecialchars($contactData['email']),
            'phone_line' => $phoneLine,
            'objet' => htmlspecialchars($contactForm->getObjet()),
            'message' => nl2br(htmlspecialchars($contactForm->getMessage())),
        ];
    }

    /**
     * Tente l'envoi de l'accusé de réception client.
     *
     * @param array<string,string> $placeholders
     * @return bool true si l'envoi a réussi, false sinon (voir handle(),
     *              qui bloque toute la demande en cas d'échec).
     */
    private function sendClientAcknowledgement(
        string $mailAddress,
        string $clientEmail,
        MailTemplateRenderer $renderer,
        array $placeholders
    ): bool {
        try {
            ['subject' => $subject, 'body' => $body] = $renderer->render('client_acknowledgement', $placeholders);

            $mail = SmtpMailerFactory::create();
            $mail->setFrom($mailAddress, 'Châtelier Web');
            $mail->addAddress($clientEmail);
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();

            return true;
        } catch (PHPMailerException|MailTemplateException $e) {
            error_log('[ContactFormHandler] Échec envoi accusé de réception : ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Envoi best-effort : un échec ici ne doit jamais annuler un
     * message déjà persisté en base et déjà confirmé à l'expéditeur
     * (voir handle()).
     *
     * @param array<string,string> $placeholders
     */
    private function sendInternalNotification(
        string $mailAddress,
        string $clientEmail,
        MailTemplateRenderer $renderer,
        array $placeholders
    ): void {
        try {
            ['subject' => $subject, 'body' => $body] = $renderer->render('internal_notification', $placeholders);

            $mail = SmtpMailerFactory::create();
            $mail->setFrom($mailAddress, 'Contact');
            $mail->addAddress($mailAddress);
            $mail->addReplyTo($clientEmail);
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();
        } catch (PHPMailerException|MailTemplateException $e) {
            error_log('[ContactFormHandler] Échec envoi notification interne : ' . $e->getMessage());
        }
    }

    #endregion
}
