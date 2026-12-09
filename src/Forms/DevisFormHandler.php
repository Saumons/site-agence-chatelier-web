<?php

namespace App\Forms;

use App\BDD\DbManager;
use App\BDD\entity\DevisFormEntity;
use App\BDD\entity\PersonneEntity;
use App\BDD\exception\DatabaseWriteException;
use App\enums\DevisFormStatutEnum;
use App\enums\DevisFormTypeEnum;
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

    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new InvalidArgumentException(
                'Méthode HTTP invalide.'
            );
        }

        $devisData = $this->extractDevisData();
        $contactData = $this->extractContactData();

        // Validation métier + BDD des options (existence, type,
        // quantité) : voir OptionManager::validateSelectedOptions().
        $validatedOptions = $this->optionManager->validateSelectedOptions(
            $devisData['optionIds'],
            $devisData['optionQuantities'],
            $devisData['projetType']
        );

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

        // insertDevisForm() gère déjà, dans une seule transaction :
        // création de la personne si besoin, insert du devis, insert
        // de chaque ligne devis_option. Pas besoin de boucle manuelle
        // ici (voir DbManager::insertDevisForm).
        $this->dbManager->insertDevisForm($devisForm);

        // Un échec d'envoi de mail ne doit jamais faire perdre une
        // demande déjà enregistrée en base : best-effort, logué.
        $this->sendConfirmationEmail($contactData, $devisForm);
    }

    #region EXTRACT

    private function extractContactData(): array
    {
        if (
            !isset($_POST['email']) ||
            !isset($_POST['contact_type'])
        ) {
            throw new InvalidArgumentException(
                'Données de contact manquantes.'
            );
        }

        $contactType = trim($_POST['contact_type']);

        if (
            !in_array(
                $contactType,
                ['particulier', 'entreprise'],
                true
            )
        ) {
            throw new InvalidArgumentException(
                'Type de contact invalide.'
            );
        }

        $estMorale = (
            $contactType === 'entreprise'
        );

        $email = trim($_POST['email']);

        if ($email === '') {
            throw new InvalidArgumentException(
                'Adresse e-mail obligatoire.'
            );
        }

        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {
            throw new InvalidArgumentException(
                'Adresse e-mail invalide.'
            );
        }

        if (mb_strlen($email) > 255) {
            throw new InvalidArgumentException(
                'Adresse e-mail trop longue.'
            );
        }

        $phone = isset($_POST['phone'])
            ? trim($_POST['phone'])
            : null;

        if ($phone === '') {
            $phone = null;
        }

        if (
            $phone !== null
            && mb_strlen($phone) > 30
        ) {
            throw new InvalidArgumentException(
                'Téléphone invalide.'
            );
        }

        $data = [
            'email' => $email,
            'phone' => $phone,
            'estMorale' => $estMorale,
            'lastname' => null,
            'firstname' => null,
            'company' => null,
            'companyName' => null,
        ];

        if (!$estMorale) {

            if (
                !isset($_POST['lastname']) ||
                !isset($_POST['firstname'])
            ) {
                throw new InvalidArgumentException(
                    'Nom ou prénom manquant.'
                );
            }

            $data['lastname'] = trim(
                $_POST['lastname']
            );

            $data['firstname'] = trim(
                $_POST['firstname']
            );

            $data['company'] = isset($_POST['company'])
                ? trim($_POST['company'])
                : null;

            if ($data['lastname'] === '') {
                throw new InvalidArgumentException(
                    'Le nom est obligatoire.'
                );
            }

            if ($data['firstname'] === '') {
                throw new InvalidArgumentException(
                    'Le prénom est obligatoire.'
                );
            }

        } else {

            if (!isset($_POST['company_name'])) {
                throw new InvalidArgumentException(
                    'Le nom de l\'entreprise est obligatoire.'
                );
            }

            $data['companyName'] = trim(
                $_POST['company_name']
            );

            if ($data['companyName'] === '') {
                throw new InvalidArgumentException(
                    'Le nom de l\'entreprise est obligatoire.'
                );
            }
        }

        return $data;
    }

    private function extractDevisData(): array
    {
        /*
        |--------------------------------------------------------------------------
        | Type de projet
        |--------------------------------------------------------------------------
        */

        if (!isset($_POST['projet_type'])) {
            throw new InvalidArgumentException(
                'Type de projet manquant.'
            );
        }

        $projetType = trim($_POST['projet_type']);

        // Plus de liste hardcodée : le type de projet est validé
        // directement contre la table `type_projet`, seule source de
        // vérité (voir ProjetTypeManager::exists()).
        if (!$this->projetTypeManager->exists($projetType)) {
            throw new InvalidArgumentException(
                'Type de projet invalide.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Nom et description du projet
        |--------------------------------------------------------------------------
        */

        $nomProjet = isset($_POST['nom_projet'])
            ? trim($_POST['nom_projet'])
            : null;

        if ($nomProjet === '') {
            $nomProjet = null;
        }

        if ($nomProjet !== null && mb_strlen($nomProjet) > 50) {
            throw new InvalidArgumentException(
                'Le nom du projet est trop long (50 caractères maximum).'
            );
        }

        $descriptionProjet = isset($_POST['description_projet'])
            ? trim($_POST['description_projet'])
            : '';

        if ($descriptionProjet === '') {
            throw new InvalidArgumentException(
                'La description du projet est obligatoire.'
            );
        }

        if (mb_strlen($descriptionProjet) > 1000) {
            throw new InvalidArgumentException(
                'La description du projet est trop longue (1000 caractères maximum).'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Nombre de pages
        |--------------------------------------------------------------------------
        */

        $pageCount = null;

        if (isset($_POST['pages_count'])) {

            if (!ctype_digit((string)$_POST['pages_count'])) {
                throw new InvalidArgumentException(
                    'Nombre de pages invalide.'
                );
            }

            $pageCount = (int)$_POST['pages_count'];

            if ($pageCount < 3) {
                throw new InvalidArgumentException(
                    'Le nombre de pages doit être supérieur à 2.'
                );
            }

            if ($pageCount > 1000) {
                throw new InvalidArgumentException(
                    'Le nombre de pages est trop élevé.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Options sélectionnées
        |--------------------------------------------------------------------------
        */

        $optionIds = [];

        if (isset($_POST['options'])) {

            if (!is_array($_POST['options'])) {
                throw new InvalidArgumentException(
                    'Format des options invalide.'
                );
            }

            foreach ($_POST['options'] as $optionId) {

                if (!ctype_digit((string)$optionId)) {
                    throw new InvalidArgumentException(
                        'Identifiant d\'option invalide.'
                    );
                }

                $optionIds[] = (int)$optionId;
            }
        }

        $optionIds = array_values(array_unique($optionIds));

        /*
        |--------------------------------------------------------------------------
        | Quantités d'options
        |--------------------------------------------------------------------------
        */

        $optionQuantities = [];

        if (isset($_POST['options_qty'])) {

            if (!is_array($_POST['options_qty'])) {
                throw new InvalidArgumentException(
                    'Format des quantités invalide.'
                );
            }

            foreach ($_POST['options_qty'] as $optionId => $quantity) {

                if (!ctype_digit((string)$optionId)) {
                    throw new InvalidArgumentException(
                        'Identifiant d\'option invalide.'
                    );
                }

                if (!ctype_digit((string)$quantity)) {
                    throw new InvalidArgumentException(
                        'Quantité invalide.'
                    );
                }

                $quantity = (int)$quantity;

                if ($quantity < 1) {
                    throw new InvalidArgumentException(
                        'Quantité invalide.'
                    );
                }

                if ($quantity > 10000) {
                    throw new InvalidArgumentException(
                        'Quantité trop importante.'
                    );
                }

                $optionQuantities[(int)$optionId] = $quantity;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Informations complémentaires
        |--------------------------------------------------------------------------
        */

        $notes = isset($_POST['notes'])
            ? trim($_POST['notes'])
            : null;

        if ($notes === '') {
            $notes = null;
        }

        if (
            $notes !== null
            && mb_strlen($notes) > 5000
        ) {
            throw new InvalidArgumentException(
                'Les informations complémentaires sont trop longues.'
            );
        }

        return [
            'projetType'        => $projetType,
            'nomProjet'         => $nomProjet,
            'descriptionProjet' => $descriptionProjet,
            'pageCount'         => $pageCount,
            'optionIds'         => $optionIds,
            'optionQuantities'  => $optionQuantities,
            'notes'             => $notes,
        ];
    }

    #endregion

    #region PRIVATE METHOD

    /**
     * Envoi best-effort : un échec ici ne doit jamais annuler une
     * demande de devis déjà persistée en base.
     */
    private function sendConfirmationEmail(array $contactData, DevisFormEntity $devisForm): void
    {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $_ENV['MAIL_HOST'] ?? '';
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['MAIL_USERNAME'] ?? '';
            $mail->Password = $_ENV['MAIL_PASSWORD'] ?? '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int)($_ENV['MAIL_PORT'] ?? 587);

            $mail->setFrom('noreply@chatelier-web.fr', 'Châtelier Web');
            $mail->addAddress('chatelier-web@outlook.fr', 'Châtelier');
            $mail->addReplyTo($contactData['email']);

            $nomProjet = $devisForm->getNomProjet();

            $mail->isHTML(true);
            $mail->Subject = $nomProjet !== null
                ? sprintf('Nouvelle demande de devis — %s', $nomProjet)
                : 'Nouvelle demande de devis';
            $mail->Body = sprintf(
                '<p>Nouvelle demande de devis de <strong>%s</strong> (%s)%s.</p>',
                htmlspecialchars($contactData['email']),
                htmlspecialchars($devisForm->getType()->value),
                $nomProjet !== null
                    ? sprintf(' — projet « %s »', htmlspecialchars($nomProjet))
                    : ''
            );

            $mail->send();
        } catch (PHPMailerException $e) {
            error_log('[DevisFormHandler] Échec envoi mail : ' . $e->getMessage());
        }
    }

    #endregion
}
