<?php

namespace App\Forms;

use App\BDD\DbManager;
use App\BDD\entity\DevisFormEntity;
use App\BDD\entity\OptionEntity;
use App\BDD\entity\PersonneEntity;
use App\BDD\entity\TypeProjetEntity;
use App\enums\DevisFormStatutEnum;
use App\enums\DevisFormTypeEnum;
use App\Forms\exception\FormValidationException;
use App\Mail\exception\MailTemplateException;
use App\Mail\MailTemplateRenderer;
use App\Manager\OptionManager;
use App\Manager\ProjetTypeManager;
use InvalidArgumentException;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

class DevisFormHandler
{
    public function __construct(
        private readonly DbManager $dbManager,
        private readonly OptionManager $optionManager,
        private readonly ProjetTypeManager $projetTypeManager
    ) {
    }

    /**
     * @throws InvalidArgumentException Méthode HTTP invalide, ou options
     *                                   falsifiées (voir OptionManager).
     * @throws FormValidationException Une ou plusieurs erreurs de
     *                                   validation du formulaire, ou
     *                                   l'accusé de réception client n'a
     *                                   pas pu être envoyé (voir
     *                                   sendClientAcknowledgement()).
     */
    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new InvalidArgumentException(
                'Méthode HTTP invalide.'
            );
        }

        ['data' => $devisData, 'errors' => $devisErrors] = $this->extractDevisData();
        ['data' => $contactData, 'errors' => $contactErrors] = $this->extractContactData();

        $errors = $devisErrors + $contactErrors;

        if (!empty($errors)) {
            throw new FormValidationException($errors);
        }

        // Validation métier + BDD des options (existence, type,
        // quantité) : voir OptionManager::validateSelectedOptions().
        // Erreurs plus profondes (falsification des identifiants via
        // devtools) que de simples erreurs de saisie : pas localisées
        // sur un champ visible du formulaire, traitées séparément.
        $validatedOptions = $this->optionManager->validateSelectedOptions(
            $devisData['optionIds'],
            $devisData['optionQuantities'],
            $devisData['projetType']
        );

        // $devisData['projetType'] a déjà été validé par
        // ProjetTypeManager::exists() dans extractDevisData() : ne peut
        // pas être null ici.
        $projetType = $this->projetTypeManager->findByCode($devisData['projetType']);

        $personne = new PersonneEntity(
            mail: $contactData['email'],
            nom: $contactData['estMorale']
                ? $contactData['companyName']
                : $contactData['lastname'],
            prenom: $contactData['estMorale'] ? null : $contactData['firstname'],
            tel: $contactData['phone'],
            estMorale: $contactData['estMorale']
        );

        $devisForm = new DevisFormEntity(
            type: DevisFormTypeEnum::from($devisData['projetType']),
            nomProjet: $devisData['nomProjet'],
            descriptionProjet: $devisData['descriptionProjet'],
            statut: DevisFormStatutEnum::aTraiter,
            infoComplementaire: $devisData['notes'],
            personne: $personne,
            options: $validatedOptions,
            nombrePages: $devisData['pageCount']
        );

        $mailAddress = $_ENV['MAIL_ADDRESS'] ?? '';
        $renderer = new MailTemplateRenderer(__DIR__ . '/../../resources/mail/devis-emails.json');

        // L'accusé de réception part AVANT toute écriture en base :
        // s'il échoue (adresse rejetée par le fournisseur SMTP, panne
        // technique...), on préfère bloquer toute la demande plutôt que
        // d'enregistrer un devis dont le client n'aura jamais la
        // confirmation. Message volontairement générique : impossible de
        // distinguer de façon fiable une adresse invalide d'une panne
        // transitoire du fournisseur SMTP.
        $acknowledgementSent = $this->sendClientAcknowledgement(
            $mailAddress,
            $contactData['email'],
            $renderer,
            $this->buildAcknowledgementPlaceholders($devisForm, $projetType)
        );

        if (!$acknowledgementSent) {
            throw new FormValidationException([
                'email' => "Il y a eu un problème avec l'envoi à cette adresse e-mail. "
                    . 'Vérifiez qu\'elle est correcte, ou réessayez plus tard.',
            ]);
        }

        // insertDevisForm() gère déjà, dans une seule transaction :
        // création de la personne si besoin, insert du devis, insert
        // de chaque ligne devis_option. Pas besoin de boucle manuelle
        // ici (voir DbManager::insertDevisForm).
        $idDevis = $this->dbManager->insertDevisForm($devisForm);

        // Notification interne : best-effort, loguée. La demande est
        // déjà enregistrée et confirmée au client, un échec ici ne doit
        // jamais la faire perdre (c'est un souci opérationnel interne,
        // à traiter via les logs, pas une raison de bloquer le client).
        $quoteSummary = $this->computeQuoteSummary($projetType, $devisData['pageCount'], $validatedOptions);
        $this->sendInternalNotification(
            $mailAddress,
            $contactData['email'],
            $renderer,
            $this->buildInternalNotificationPlaceholders(
                $contactData,
                $devisForm,
                $projetType,
                $quoteSummary,
                $idDevis
            )
        );
    }

    #region EXTRACT

    /**
     * @return array{data: array<string,mixed>, errors: array<string,string>}
     */
    private function extractContactData(): array
    {
        $errors = [];
        $data = [
            'email' => '',
            'phone' => null,
            'estMorale' => false,
            'lastname' => null,
            'firstname' => null,
            'company' => null,
            'companyName' => null,
        ];

        $contactType = isset($_POST['contact_type']) ? trim((string)$_POST['contact_type']) : '';
        $validContactType = in_array($contactType, ['particulier', 'entreprise'], true);

        if (!$validContactType) {
            $errors['contact_type'] = 'Le type de contact est invalide.';
        } else {
            $data['estMorale'] = ($contactType === 'entreprise');
        }

        $email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';

        if ($email === '') {
            $errors['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "L'adresse e-mail est invalide.";
        } elseif (mb_strlen($email) > 255) {
            $errors['email'] = "L'adresse e-mail est trop longue.";
        } else {
            $data['email'] = $email;
        }

        $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';

        if ($phone === '') {
            $data['phone'] = null;
        } elseif (mb_strlen($phone) > 30) {
            $errors['phone'] = 'Le numéro de téléphone est invalide.';
        } else {
            $data['phone'] = $phone;
        }

        // Les champs ci-dessous ne sont requis/pertinents que pour une
        // branche précise de contact_type : inutile (et trompeur) de
        // les valider si contact_type lui-même n'a pas pu être
        // déterminé.
        if ($validContactType && !$data['estMorale']) {
            $lastname = isset($_POST['lastname']) ? trim((string)$_POST['lastname']) : '';
            $firstname = isset($_POST['firstname']) ? trim((string)$_POST['firstname']) : '';

            $data['company'] = isset($_POST['company']) ? trim((string)$_POST['company']) : null;
            if ($data['company'] === '') {
                $data['company'] = null;
            }

            if ($lastname === '') {
                $errors['lastname'] = 'Le nom est obligatoire.';
            } else {
                $data['lastname'] = $lastname;
            }

            if ($firstname === '') {
                $errors['firstname'] = 'Le prénom est obligatoire.';
            } else {
                $data['firstname'] = $firstname;
            }
        } elseif ($validContactType) {
            $companyName = isset($_POST['company_name']) ? trim((string)$_POST['company_name']) : '';

            if ($companyName === '') {
                $errors['company_name'] = "Le nom de l'entreprise est obligatoire.";
            } else {
                $data['companyName'] = $companyName;
            }
        }

        return ['data' => $data, 'errors' => $errors];
    }

    /**
     * @return array{data: array<string,mixed>, errors: array<string,string>}
     */
    private function extractDevisData(): array
    {
        $errors = [];
        $data = [
            'projetType' => null,
            'nomProjet' => null,
            'descriptionProjet' => '',
            'pageCount' => null,
            'optionIds' => [],
            'optionQuantities' => [],
            'notes' => null,
        ];

        /*
        |--------------------------------------------------------------------------
        | Type de projet
        |--------------------------------------------------------------------------
        */

        $projetType = isset($_POST['projet_type']) ? trim((string)$_POST['projet_type']) : '';

        if ($projetType === '') {
            $errors['projet_type'] = 'Le type de projet est manquant.';
        } elseif (!$this->projetTypeManager->exists($projetType)) {
            // Pas de liste hardcodée : le type de projet est validé
            // directement contre la table `type_projet`, seule source
            // de vérité (voir ProjetTypeManager::exists()).
            $errors['projet_type'] = 'Le type de projet est invalide.';
        } else {
            $data['projetType'] = $projetType;
        }

        /*
        |--------------------------------------------------------------------------
        | Nom et description du projet
        |--------------------------------------------------------------------------
        */

        $nomProjet = isset($_POST['nom_projet']) ? trim((string)$_POST['nom_projet']) : '';

        if ($nomProjet === '') {
            $data['nomProjet'] = null;
        } elseif (mb_strlen($nomProjet) > 50) {
            $errors['nom_projet'] = 'Le nom du projet est trop long (50 caractères maximum).';
        } else {
            $data['nomProjet'] = $nomProjet;
        }

        $descriptionProjet = isset($_POST['description_projet']) ? trim((string)$_POST['description_projet']) : '';

        if ($descriptionProjet === '') {
            $errors['description_projet'] = 'La description du projet est obligatoire.';
        } elseif (mb_strlen($descriptionProjet) > 1000) {
            $errors['description_projet'] = 'La description du projet est trop longue (1000 caractères maximum).';
        } else {
            $data['descriptionProjet'] = $descriptionProjet;
        }

        /*
        |--------------------------------------------------------------------------
        | Nombre de pages
        |--------------------------------------------------------------------------
        */

        if (
            $data['projetType'] === DevisFormTypeEnum::vitrine->value
            && isset($_POST['pages_count'])
            && $_POST['pages_count'] !== ''
        ) {
            if (!ctype_digit((string)$_POST['pages_count'])) {
                $errors['pages_count'] = 'Le nombre de pages est invalide.';
            } else {
                $pageCount = (int)$_POST['pages_count'];

                if ($pageCount < 3) {
                    $errors['pages_count'] = 'Le nombre de pages doit être supérieur à 2.';
                } elseif ($pageCount > 1000) {
                    $errors['pages_count'] = 'Le nombre de pages est trop élevé.';
                } else {
                    $data['pageCount'] = $pageCount;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Options sélectionnées
        |--------------------------------------------------------------------------
        */

        if (isset($_POST['options'])) {
            if (!is_array($_POST['options'])) {
                $errors['options'] = 'Le format des options est invalide.';
            } else {
                $optionIds = [];

                foreach ($_POST['options'] as $optionId) {
                    if (!ctype_digit((string)$optionId)) {
                        $errors['options'] = "Un identifiant d'option est invalide.";
                        $optionIds = [];
                        break;
                    }

                    $optionIds[] = (int)$optionId;
                }

                $data['optionIds'] = array_values(array_unique($optionIds));
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Quantités d'options
        |--------------------------------------------------------------------------
        */

        if (isset($_POST['options_qty'])) {
            if (!is_array($_POST['options_qty'])) {
                $errors['options_qty'] = 'Le format des quantités est invalide.';
            } else {
                $optionQuantities = [];

                foreach ($_POST['options_qty'] as $optionId => $quantity) {
                    if (!ctype_digit((string)$optionId) || !ctype_digit((string)$quantity)) {
                        $errors['options_qty'] = "Une quantité d'option est invalide.";
                        $optionQuantities = [];
                        break;
                    }

                    $quantity = (int)$quantity;

                    if ($quantity < 1 || $quantity > 10000) {
                        $errors['options_qty'] = "Une quantité d'option est invalide.";
                        $optionQuantities = [];
                        break;
                    }

                    $optionQuantities[(int)$optionId] = $quantity;
                }

                $data['optionQuantities'] = $optionQuantities;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Informations complémentaires
        |--------------------------------------------------------------------------
        */

        $notes = isset($_POST['notes']) ? trim((string)$_POST['notes']) : '';

        if ($notes === '') {
            $data['notes'] = null;
        } elseif (mb_strlen($notes) > 5000) {
            $errors['notes'] = 'Les informations complémentaires sont trop longues.';
        } else {
            $data['notes'] = $notes;
        }

        return ['data' => $data, 'errors' => $errors];
    }

    #endregion

    #region QUOTE SUMMARY

    /**
     * Recalcule, côté serveur, la charge et le prix estimés — jamais à
     * partir d'une valeur envoyée par le client (seul calculator.js
     * affiche un résumé en direct, purement indicatif, jamais transmis
     * ni fait confiance). Reproduit exactement la formule de
     * calculator.js : poids de base du type + pages au-delà du forfait
     * (linéaire, poidsParPage par page) + somme des options (jours/homme
     * × quantité, ou × 1 si l'option n'est pas quantifiable).
     *
     * @param OptionEntity[] $options
     * @return array{totalDays: float, totalPrice: float, linesHtml: string}
     */
    private function computeQuoteSummary(TypeProjetEntity $projetType, ?int $pageCount, array $options): array
    {
        $totalDays = $projetType->getPoidsBase();
        $lines = [];

        if ($projetType->getPagesIncluses() !== null && $projetType->getPoidsParPage() !== null) {
            $included = $projetType->getPagesIncluses();
            $actualPages = $pageCount ?? $included;
            $extraPages = max(0, $actualPages - $included);

            if ($extraPages > 0) {
                $extraDays = $extraPages * $projetType->getPoidsParPage();
                $totalDays += $extraDays;
                $lines[] = sprintf(
                    '%d pages au total (%d incluses + %d) : %s j/h',
                    $actualPages,
                    $included,
                    $extraPages,
                    $this->formatDays($extraDays)
                );
            }
        }

        foreach ($options as $option) {
            $rawQuantity = $option->getNbAttribut();
            $quantity = $rawQuantity ?? 1;
            $days = $option->getNbJourHomme() * $quantity;
            $totalDays += $days;

            $label = $rawQuantity !== null
                ? sprintf('%s ×%d', $option->getNom(), $rawQuantity)
                : $option->getNom();

            $lines[] = sprintf('%s : %s j/h', htmlspecialchars($label), $this->formatDays($days));
        }

        $linesHtml = empty($lines)
            ? '<p>Aucune option sélectionnée.</p>'
            : '<ul><li>' . implode('</li><li>', $lines) . '</li></ul>';

        return [
            'totalDays' => $totalDays,
            'totalPrice' => $totalDays * $projetType->getTauxJournalier(),
            'linesHtml' => $linesHtml,
        ];
    }

    private function formatDays(float $days): string
    {
        $formatted = rtrim(rtrim(number_format($days, 2, '.', ''), '0'), '.');

        return $formatted === '' ? '0' : $formatted;
    }

    private function formatPrice(float $price): string
    {
        return number_format($price, 2, ',', ' ') . ' €';
    }

    #endregion

    #region MAIL

    /**
     * @return array<string,string>
     */
    private function buildAcknowledgementPlaceholders(DevisFormEntity $devisForm, TypeProjetEntity $projetType): array
    {
        $nomProjet = $devisForm->getNomProjet();

        return [
            'project_type' => htmlspecialchars($projetType->getLibelle()),
            'project_mention' => $nomProjet !== null
                ? sprintf(' — projet « %s »', htmlspecialchars($nomProjet))
                : '',
        ];
    }

    /**
     * @param array<string,mixed> $contactData
     * @param array{totalDays: float, totalPrice: float, linesHtml: string} $quoteSummary
     * @return array<string,string>
     */
    private function buildInternalNotificationPlaceholders(
        array $contactData,
        DevisFormEntity $devisForm,
        TypeProjetEntity $projetType,
        array $quoteSummary,
        int $idDevis
    ): array {
        $nomProjet = $devisForm->getNomProjet();
        $personne = $devisForm->getPersonne();

        $contactSummary = $personne->isEstMorale()
            ? $personne->getNom()
            : trim($personne->getPrenom() . ' ' . $personne->getNom());

        $phoneLine = $personne->getFormattedTel() !== null
            ? sprintf(' — Tél. : %s', htmlspecialchars($personne->getFormattedTel()))
            : '';

        $projectNameLine = $nomProjet !== null
            ? sprintf('<p><strong>Nom du projet :</strong> %s</p>', htmlspecialchars($nomProjet))
            : '';
        $pagesLine = $devisForm->getNombrePages() !== null
            ? sprintf('<p><strong>Nombre de pages :</strong> %d</p>', $devisForm->getNombrePages())
            : '';

        $notesLine = $devisForm->getInfoComplementaire() !== null
            ? sprintf(
                '<p><strong>Informations complémentaires :</strong><br>%s</p>',
                nl2br(htmlspecialchars($devisForm->getInfoComplementaire()))
            )
            : '';

        return [
            'devis_id' => (string)$idDevis,
            'project_suffix' => $nomProjet !== null ? sprintf(' — %s', $nomProjet) : '',
            'contact_summary' => htmlspecialchars($contactSummary),
            'client_email' => htmlspecialchars($contactData['email']),
            'phone_line' => $phoneLine,
            'project_type' => htmlspecialchars($projetType->getLibelle()),
            'project_name_line' => $projectNameLine,
            'description_projet' => nl2br(htmlspecialchars($devisForm->getDescriptionProjet())),
            'pages_line' => $pagesLine,
            'options_lines_html' => $quoteSummary['linesHtml'],
            'total_days' => $this->formatDays($quoteSummary['totalDays']),
            'total_price' => $this->formatPrice($quoteSummary['totalPrice']),
            'notes_line' => $notesLine,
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

            $mail = $this->createMailer();
            $mail->setFrom($mailAddress, 'Châtelier Web');
            $mail->addAddress($clientEmail);
            $mail->Subject = 'Nous avons bien reçu votre demande de devis';
            $mail->Body = $body;
            $mail->send();

            return true;
        } catch (PHPMailerException|MailTemplateException $e) {
            error_log('[DevisFormHandler] Échec envoi accusé de réception : ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Envoi best-effort : un échec ici ne doit jamais annuler une
     * demande de devis déjà persistée en base et déjà confirmée au
     * client (voir handle()).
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

            $mail = $this->createMailer();
            $mail->setFrom($mailAddress, 'Devis');
            $mail->addAddress($mailAddress);
            $mail->addReplyTo($clientEmail);
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();
        } catch (PHPMailerException|MailTemplateException $e) {
            error_log('[DevisFormHandler] Échec envoi notification interne : ' . $e->getMessage());
        }
    }

    /**
     * Configuration SMTP commune aux deux mails (voir .env : MAIL_HOST,
     * MAIL_USERNAME, MAIL_PASSWORD, MAIL_PORT). From/To/Subject/Body
     * restent à la charge de chaque appelant.
     */
    private function createMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $_ENV['MAIL_HOST'] ?? '';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'] ?? '';
        $mail->Password = $_ENV['MAIL_PASSWORD'] ?? '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int)($_ENV['MAIL_PORT'] ?? 587);
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        return $mail;
    }

    #endregion
}
