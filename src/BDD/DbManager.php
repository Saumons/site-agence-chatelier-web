<?php

namespace App\BDD;

#region Dépendances
use App\BDD\entity\ContactFormEntity;
use App\BDD\entity\DevisFormEntity;
use App\BDD\entity\PersonneEntity;
use App\BDD\entity\OptionEntity;
use App\BDD\entity\TypeProjetEntity;
use App\BDD\exception\DatabaseReadException;
use App\BDD\exception\DatabaseWriteException;
use App\enums\DevisFormStatutEnum;
use App\enums\DevisFormTypeEnum;
use App\enums\OptionTypeEnum;
use PDO;
use PDOException;

#endregion

final class DbManager
{
    #region Properties
    private const DATE_FORMAT = 'd-m-Y H:i:s';
    private PDO $connexion;

    #endregion

    #region Constructor

    public function __construct(PDO $connexion)
    {
        $this->connexion = $connexion;
    }

    #endregion

    #region SELECT

    #region CONTACT_FORM

    /**
     * Récupère tous les enregistrements de la
     * table CONTACT_FORM
     * @return ContactFormEntity[] liste des résultats du formulaire de contact
     *  (ContactFormEntity)
     */
    public function findAllContactForm(): array
    {
        try {
            $sql = "SELECT *
                        FROM `contact_form` cf
                        JOIN personne p
                            ON cf.emailPersonne = p.email";

            $stmt = $this->connexion->prepare($sql);
            $stmt->execute();

            $contactsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $contacts = [];

            foreach ($contactsData as $contact) {
                $contacts[] = new ContactFormEntity(
                    objet: (string)$contact['objet'],
                    message: (string)$contact['message'],
                    personne: new PersonneEntity(
                        mail: (string)$contact['email'],
                        nom: (string)$contact['nom'],
                        prenom: $contact['prenom'],             // nullable
                        tel: $contact['tel'],                   // nullable
                        estMorale: (bool)$contact['estMorale'],
                    ),
                    idContact: (int)$contact['idContact']
                );
            }

            return $contacts;

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture CONTACT_FORM (findAll) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                'Erreur impossible de lire les données des formulaires de contact.',
                0,
                $e
            );
        }
    }

    /**
     * Récupère un enregistrement de la table CONTACT_FORM
     * à partir de son identifiant
     * @param int $idContact identifiant du résultat du formulaire de contact
     * @return ContactFormEntity|null résultat du formulaire de contact ou null si pas trouvé
     */
    public function findContactFormById(int $idContact): ?ContactFormEntity
    {
        try {
            $sql = "SELECT *
                        FROM `contact_form` cf
                        JOIN personne p
                            ON cf.emailPersonne = p.email
                        WHERE idContact = :idContact";

            $stmt = $this->connexion->prepare($sql);
            $stmt->execute([
                'idContact' => $idContact
            ]);

            $contact = $stmt->fetch(PDO::FETCH_ASSOC);

            if (empty($contact)) {
                return null;
            }

            return new ContactFormEntity(
                objet: (string)$contact['objet'],
                message: (string)$contact['message'],
                personne: new PersonneEntity(
                    mail: (string)$contact['email'],
                    nom: (string)$contact['nom'],
                    prenom: $contact['prenom'],                     // nullable
                    tel: $contact['tel'],                           // nullable
                    estMorale: (bool)$contact['estMorale'],
                ),
                idContact: $contact['idContact']
            );

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture CONTACT_FORM (contact id:{$idContact}) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                "Erreur impossible de lire les données du formulaire de contact id:{$idContact}",
                0,
                $e
            );
        }
    }

    #endregion

    #region DEVIS_FORM

    /**
     * Récupère tous les enregistrements de la
     * table DEVIS_FORM
     * @return DevisFormEntity[] liste des devis (DevisFormEntity)
     */
    public function findAllDevisForm(): array
    {
        try {
            $sql = "SELECT df.*,
                                p.*,
                                o.idOption,
                                o.nom AS nomOption,
                                o.type AS typeOption,
                                o.nbJourHomme,
                                do.compteur
                        FROM devis_form df
                        JOIN personne p
                            ON p.email = df.emailPersonne
                        LEFT JOIN devis_option do
                            ON do.idDevis = df.idDevis
                        LEFT JOIN `option` o
                            ON o.idOption = do.idOption";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute();
            $devisData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $devisMap = [];
            foreach ($devisData as $ligne) {

                $idDevis = $ligne['idDevis'];

                if (!isset($devisMap[$idDevis])) {
                    $enumStatut = DevisFormStatutEnum::tryFrom($ligne['statut']);
                    $enumType = DevisFormTypeEnum::tryFrom($ligne['type']);

                    if ($enumStatut === null) {
                        throw new DatabaseReadException(sprintf(
                            "Le statut {$ligne['statut']} est invalide. pour le devis id:{$idDevis}."
                        ));
                    } elseif ($enumType === null) {
                        throw new DatabaseReadException(
                            "Le type {$ligne['type']} est invalide. pour le devis id:{$idDevis}."
                        );
                    }
                    $devisMap[$idDevis] = new DevisFormEntity(
                        type: $enumType,
                        nomProjet: $ligne['nomProjet'],                                     // nullable
                        descriptionProjet: (string)$ligne['descriptionProjet'],
                        nombrePages: $ligne['nombrePages'] !== null
                            ? (int)$ligne['nombrePages']
                            : null,
                        statut: $enumStatut,
                        infoComplementaire: $ligne['informationComplementaire'],            // nullable
                        personne: new PersonneEntity(
                            mail: (string)$ligne['email'],
                            nom: (string)$ligne['nom'],
                            prenom: $ligne['prenom'],                                       // nullable
                            tel: $ligne['tel'],                                             // nullable
                            estMorale: (bool)$ligne['estMorale'],
                        ),
                        idDevis: (int)$idDevis,
                        options: []
                    );
                }

                if ($ligne['idOption'] !== null) {
                    $enumTypeOption = OptionTypeEnum::tryFrom($ligne['typeOption']);

                    if ($enumTypeOption === null) {
                        $idOption = (int)$ligne['idOption'];
                        throw new DatabaseReadException(
                            "Le type {$ligne['typeOption']} est invalide. pour l'option' id:{$idOption}."
                        );
                    }
                    $devisMap[$idDevis]->addOption(
                        new OptionEntity(
                            nom: (string)$ligne['nomOption'],
                            nbJourHomme: (float)$ligne['nbJourHomme'],
                            type: $enumTypeOption,
                            nbAttribut: $ligne['compteur'],                 // nullable
                            idOption: (int)$ligne['idOption']
                        )
                    );
                }
            }

            return array_values($devisMap);
        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture DEVIS_FORM (findAll) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                'Erreur impossible de lire les données des devis.',
                0,
                $e
            );
        }
    }

    /**
     * Récupère un enregistrement de la table DEVIS_FORM
     * à partir de son identifiant
     * @param int $idDevis identifiant du devis
     * @return DevisFormEntity|null Devis ou null si pas trouvé
     */
    public function findDevisFormById(int $idDevis): ?DevisFormEntity
    {
        try {
            $sql = "SELECT df.*,
                            p.*,
                            o.idOption,
                            o.nom AS nomOption,
                            o.type AS typeOption,
                            o.nbJourHomme,
                            do.compteur
                    FROM devis_form df
                    JOIN personne p
                        ON p.email = df.emailPersonne
                    LEFT JOIN devis_option do
                        ON do.idDevis = df.idDevis
                    LEFT JOIN `option` o
                        ON o.idOption = do.idOption
                    WHERE df.idDevis = :idDevis";

            $stmt = $this->connexion->prepare($sql);
            $stmt->execute(['idDevis' => $idDevis]);

            $devisData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($devisData)) {
                return null;
            }

            $devis = null;

            foreach ($devisData as $ligne) {

                if ($devis === null) {

                    $enumStatut = DevisFormStatutEnum::tryFrom($ligne['statut']);
                    $enumType = DevisFormTypeEnum::tryFrom($ligne['type']);

                    if ($enumStatut === null) {
                        throw new DatabaseReadException(
                            "Le statut {$ligne['statut']} est invalide pour le devis id:{$idDevis}."
                        );
                    }

                    if ($enumType === null) {
                        throw new DatabaseReadException(
                            "Le type {$ligne['type']} est invalide pour le devis id:{$idDevis}."
                        );
                    }

                    $devis = new DevisFormEntity(
                        type: $enumType,
                        nomProjet: $ligne['nomProjet'],                                         // nullable
                        descriptionProjet: (string)$ligne['descriptionProjet'],
                        nombrePages: $ligne['nombrePages'] !== null
                            ? (int)$ligne['nombrePages']
                            : null,
                        statut: $enumStatut,
                        infoComplementaire: $ligne['informationComplementaire'],                // nullable
                        personne: new PersonneEntity(
                            mail: (string)$ligne['email'],
                            nom: (string)$ligne['nom'],
                            prenom: $ligne['prenom'],                                           // nullable
                            tel: $ligne['tel'],                                                 // nullable
                            estMorale: (bool)$ligne['estMorale'],
                        ),
                        idDevis: (int)$ligne['idDevis'],
                        options: []
                    );
                }

                if ($ligne['idOption'] !== null) {
                    $enumTypeOption = OptionTypeEnum::tryFrom($ligne['typeOption']);

                    if ($enumTypeOption === null) {
                        $idOption = (int)$ligne['idOption'];
                        throw new DatabaseReadException(
                            "Le type {$ligne['typeOption']} est invalide. pour l'option' id:{$idOption}."
                        );
                    }
                    $devis->addOption(
                        new OptionEntity(
                            nom: (string)$ligne['nomOption'],
                            nbJourHomme: (float)$ligne['nbJourHomme'],
                            type: $enumTypeOption,
                            nbAttribut: $ligne['compteur'],                 // nullable
                            idOption: (int)$ligne['idOption']
                        )
                    );
                }
            }

            return $devis;

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture DEVIS_FORM (devis id:{$idDevis}) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                "Erreur impossible de lire les données du devis id:{$idDevis}",
                0,
                $e
            );
        }
    }

    #endregion

    #region OPTION

    /**
     * Récupère tous les enregistrements de la
     * table OPTION, y compris leur quantité par défaut de catalogue
     * (`compteurParDefaut`).
     *
     * nbAttribut n'est volontairement jamais renseigné ici : il ne
     * porte de sens que pour une option déjà attachée à un devis
     * précis (voir findAllDevisForm/findDevisFormById), jamais pour
     * une ligne brute du catalogue.
     *
     * @return OptionEntity[] liste des options (OptionEntity)
     */
    public function findAllOption(): array
    {
        try {
            $sql = "SELECT * FROM `option`";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute();
            $optionsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $options = [];
            foreach ($optionsData as $option) {

                $enumTypeOption = OptionTypeEnum::tryFrom($option['type']);

                if ($enumTypeOption === null) {
                    $idOption = (int)$option['idOption'];
                    throw new DatabaseReadException(
                        "Le type {$option['type']} est invalide. pour l'option' id:{$idOption}."
                    );
                }

                $options[] = new OptionEntity(
                    nom: (string)$option['nom'],
                    nbJourHomme: (float)$option['nbJourHomme'],
                    type: $enumTypeOption,
                    idOption: (int)$option['idOption'],
                    // Quantité par défaut de catalogue ; null = option non quantifiable.
                    compteurParDefaut: $option['compteurParDefaut'] !== null
                        ? (int)$option['compteurParDefaut']
                        : null,
                );
            }
            return $options;

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture OPTION (findAll) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                'Erreur impossible de lire les données des options.',
                0,
                $e
            );
        }
    }

    /**
     * Récupère un enregistrement de la table OPTION
     * à partir de son identifiant, y compris sa quantité par défaut
     * de catalogue (`compteurParDefaut`, voir findAllOption).
     *
     * @param int $idOption identifiant de l'option
     * @return OptionEntity|null Option ou null si pas trouvé
     */
    public function findOptionById(int $idOption): ?OptionEntity
    {
        try {
            $sql = "SELECT * FROM `option`
                    WHERE idOption = :idOption";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute(["idOption" => $idOption]);
            $optionData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (empty($optionData)) {
                return null;
            } else {

                $enumTypeOption = OptionTypeEnum::tryFrom($optionData['type']);

                if ($enumTypeOption === null) {
                    $idOption = (int)$optionData['idOption'];
                    throw new DatabaseReadException(
                        "Le type {$optionData['type']} est invalide. pour l'option' id:{$idOption}."
                    );
                }

                return new OptionEntity(
                    nom: (string)$optionData['nom'],
                    nbJourHomme: (float)$optionData['nbJourHomme'],
                    type: $enumTypeOption,
                    idOption: (int)$optionData['idOption'],
                    // Quantité par défaut de catalogue ; null = option non quantifiable.
                    compteurParDefaut: $optionData['compteurParDefaut'] !== null
                        ? (int)$optionData['compteurParDefaut']
                        : null,
                );
            }
        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture OPTION (option id:{$idOption}) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                "Erreur impossible de lire les données de l'option id:{$idOption}",
                0,
                $e
            );
        }
    }

    #endregion

    #region TYPE_PROJET

    /**
     * Récupère tous les enregistrements de la table TYPE_PROJET.
     *
     * @return TypeProjetEntity[] liste des types de projet
     */
    public function findAllTypeProjet(): array
    {
        try {
            $sql = "SELECT * FROM `type_projet`
                    ORDER BY poidsBase ASC";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute();
            $typesData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $types = [];
            foreach ($typesData as $type) {
                $types[] = $this->hydrateTypeProjet($type);
            }
            return $types;

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture TYPE_PROJET (findAll) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                'Erreur impossible de lire les données des types de projet.',
                0,
                $e
            );
        }
    }

    /**
     * Récupère un enregistrement de la table TYPE_PROJET à partir de
     * son code ('vitrine', 'commerce', 'webApp').
     *
     * @param string $code code du type de projet
     * @return TypeProjetEntity|null Type de projet ou null si pas trouvé
     */
    public function findTypeProjetByCode(string $code): ?TypeProjetEntity
    {
        try {
            $sql = "SELECT * FROM `type_projet`
                    WHERE code = :code";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute(['code' => $code]);
            $typeData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (empty($typeData)) {
                return null;
            }

            return $this->hydrateTypeProjet($typeData);

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture TYPE_PROJET (code:{$code}) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                "Erreur impossible de lire les données du type de projet code:{$code}",
                0,
                $e
            );
        }
    }

    /**
     * Hydrate une ligne `type_projet` en TypeProjetEntity. `code` est
     * converti en DevisFormTypeEnum : même garde-fou que pour les
     * autres enums de ce fichier en cas de valeur incohérente en
     * base. Les deux champs de pagination sont soit tous null, soit
     * tous renseignés (contrainte vérifiée par TypeProjetEntity
     * lui-même).
     *
     * @param array<string,mixed> $ligne
     */
    private function hydrateTypeProjet(array $ligne): TypeProjetEntity
    {
        $enumCode = DevisFormTypeEnum::tryFrom((string)$ligne['code']);

        if ($enumCode === null) {
            throw new DatabaseReadException(
                "Le code {$ligne['code']} est invalide pour un type de projet."
            );
        }

        return new TypeProjetEntity(
            code: $enumCode,
            libelle: (string)$ligne['libelle'],
            poidsBase: (float)$ligne['poidsBase'],
            tauxJournalier: (float)$ligne['tauxJournalier'],
            pagesIncluses: $ligne['pagesIncluses'] !== null ? (int)$ligne['pagesIncluses'] : null,
            poidsParPage: $ligne['poidsParPage'] !== null ? (float)$ligne['poidsParPage'] : null,
        );
    }

    #endregion

    #region PERSONNE

    /**
     * Récupère tous les enregistrements de la
     * table PERSONNE
     * @return PersonneEntity[] liste des personnes (PersonneEntity)
     */
    public function findAllPersonne(): array
    {
        try {
            $sql = "SELECT * FROM `personne`";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute();
            $personnesData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $personnes = [];
            foreach ($personnesData as $personne) {
                $personnes[] = new PersonneEntity(
                    mail: (string)$personne['email'],
                    nom: (string)$personne['nom'],
                    prenom: $personne['prenom'],                // nullable
                    tel: $personne['tel'],                      // nullable
                    estMorale: (bool)$personne['estMorale'],
                );
            }
            return $personnes;
        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture PERSONNE (findAll) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                'Erreur impossible de lire les données des personnes.',
                0,
                $e
            );
        }
    }

    /**
     * Récupère un enregistrement de la table PERSONNE
     * à partir de son email (clé primaire)
     * @param string $mailPersonne identifiant de la personne
     * @return PersonneEntity|null Personne ou null si pas trouvé
     */
    public function findPersonneByEmail(string $mailPersonne): ?PersonneEntity
    {
        try {
            $sql = "SELECT * FROM `personne`
                    WHERE email = :mailPersonne";
            $stmt = $this->connexion->prepare($sql);
            $stmt->execute(["mailPersonne" => $mailPersonne]);
            $personneData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (empty($personneData)) {
                return null;
            } else {
                return new PersonneEntity(
                    mail: (string)$personneData['email'],
                    nom: (string)$personneData['nom'],
                    prenom: $personneData['prenom'],                    // nullable
                    tel: $personneData['tel'],                          // nullable
                    estMorale: (bool)$personneData['estMorale'],
                );
            }
        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur lecture PERSONNE (personne mail:{$mailPersonne}) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseReadException(
                "Erreur impossible de lire les données de la personne mail:{$mailPersonne}",
                0,
                $e
            );
        }
    }

    #endregion

    #endregion

    #region INSERT

    #region CONTACT_FORM

    /**
     * Insère un formulaire de contact.
     *
     * @param ContactFormEntity $contactForm formulaire de contact
     * @return int L'identifiant (idContact) généré par l'insertion.
     * @throws DatabaseWriteException En cas d'erreur d'écriture en base.
     */
    public function insertContactForm(ContactFormEntity $contactForm): int
    {
        try {
            // Une erreur annule les insertions associées.
            $this->connexion->beginTransaction();

            // Crée la personne si elle n'existe pas encore.
            $personne = $contactForm->getPersonne();
            $email = $personne->getMail();
            if ($this->findPersonneByEmail($email) === null) {
                $this->insertPersonne($personne);
            }

            $sql = "INSERT INTO `contact_form` (objet, message, emailPersonne)
                            VALUES (:objet, :message, :emailPersonne)";
            $this->connexion
                ->prepare($sql)
                ->execute([
                    'objet' => $contactForm->getObjet(),
                    'message' => $contactForm->getMessage(),
                    'emailPersonne' => $email,
                ]);
            $idContact = (int)$this->connexion->lastInsertId();
            $this->connexion->commit();

            return $idContact;

        } catch (PDOException $e) {

            if ($this->connexion->inTransaction()) {
                $this->connexion->rollBack();
            }
            error_log(
                sprintf(
                    "[%s] Erreur écriture CONTACT_FORM : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseWriteException(
                "Erreur impossible d'insérer un formulaire de contact",
                0,
                $e
            );
        }
    }

    #endregion

    #region DEVIS_FORM

    /**
     * Insert un formulaire de devis
     *
     * @param DevisFormEntity $devisForm formulaire de devis à insérer
     * @return int L'identifiant (idDevis) généré par l'insertion.
     * @throws DatabaseWriteException En cas d'erreur d'écriture en base.
     */
    public function insertDevisForm(DevisFormEntity $devisForm): int
    {
        try {
            // Permet de rollback l'insert de personne si l'insert de
            // contactForm génère une erreur
            $this->connexion->beginTransaction();

            // Crée la personne si elle n'existe pas encore.
            $personne = $devisForm->getPersonne();
            $email = $personne->getMail();
            if ($this->findPersonneByEmail($email) === null) {
                $this->insertPersonne($personne);
            }

            $sql = "INSERT INTO `devis_form` (type, nomProjet, descriptionProjet, nombrePages,
                                        informationComplementaire, statut, emailPersonne)
                                    VALUES (:type,:nomProjet,:descriptionProjet,:nombrePages,
                                            :informationComplementaire,:statut, :emailPersonne);";
            $this->connexion
                ->prepare($sql)
                ->execute([
                    'type' => $devisForm->getType()->value,
                    'nomProjet' => $devisForm->getNomProjet(),                              // nullable
                    'descriptionProjet' => $devisForm->getDescriptionProjet(),
                    'nombrePages' => $devisForm->getNombrePages(),                          // nullable
                    'informationComplementaire' => $devisForm->getInfoComplementaire(),     // nullable
                    'statut' => $devisForm->getStatut()->value,
                    'emailPersonne' => $email,
                ]);

            $idDevis = (int)$this->connexion->lastInsertId();
            foreach ($devisForm->getOptions() as $option) {
                $this->insertDevisOption($idDevis, $option);
            }

            $this->connexion->commit();

            return $idDevis;

        } catch (PDOException $e) {
            if ($this->connexion->inTransaction()) {
                $this->connexion->rollBack();
            }
            error_log(
                sprintf(
                    "[%s] Erreur écriture DEVIS_FORM : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseWriteException(
                "Erreur impossible d'insérer le formulaire de devis",
                0,
                $e
            );
        }
    }

    #endregion

    #region DEVIS_OPTION

    /**
     * Insert le lien entre un devis et une option
     *
     * @param int $devisFormID id du devis
     * @param OptionEntity $option option
     * @throws DatabaseWriteException En cas d'erreur d'écriture en base.
     */
    public function insertDevisOption(int $devisFormID, OptionEntity $option): void
    {
        try {

            $sql = "INSERT INTO `devis_option` (idDevis, idOption, compteur)
                                        VALUES (:idDevis,:idOption,:compteur);";
            $this->connexion
                ->prepare($sql)
                ->execute([
                    'idDevis' => $devisFormID,
                    'idOption' => $option->getIdOption(),
                    'compteur' => $option->getNbAttribut(),     // nullable
                ]);

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur écriture DEVIS_OPTION (idDevis:{$devisFormID} / idOption{$option->getIdOption()}) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseWriteException(
                "Erreur impossible d'insérer le lien entre devis et option",
                0,
                $e
            );
        }
    }

    #endregion

    #region OPTION

    /**
     * Insert une option
     *
     * @param OptionEntity $option option à insérer
     * @throws DatabaseWriteException En cas d'erreur d'écriture en base.
     */
    public function insertOption(OptionEntity $option): void
    {
        try {
            $sql = "INSERT INTO `option` (nom,type,nbJourHomme,compteurParDefaut)
                                    VALUES (:nom,:type,:nbJourHomme,:compteurParDefaut);";
            $this->connexion
                ->prepare($sql)
                ->execute([
                    'nom' => $option->getNom(),
                    'type' => $option->getType()->value,
                    'nbJourHomme' => $option->getNbJourHomme(),
                    'compteurParDefaut' => $option->getCompteurParDefaut(),   // nullable
                ]);

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur écriture OPTION (option:{$option->getNom()}) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseWriteException(
                "Erreur impossible d'insérer l'option",
                0,
                $e
            );
        }
    }

    #endregion

    #region PERSONNE

    /**
     * Insert une personne
     *
     * @param PersonneEntity $personne personne à insérer
     * @throws DatabaseWriteException En cas d'erreur d'écriture en base.
     */
    public function insertPersonne(PersonneEntity $personne): void
    {
        try {
            $sql = "INSERT INTO `personne` (email,nom,prenom,tel,estMorale)
                                VALUES (:email,:nom,:prenom,:tel,:estMorale);";
            $this->connexion
                ->prepare($sql)
                ->execute([
                    'email' => $personne->getMail(),
                    'nom' => $personne->getNom(),
                    'prenom' => $personne->getPrenom(),         // nullable
                    'tel' => $personne->getTel(),               // nullable
                    'estMorale' => $personne->isEstMorale() ? 1 : 0,
                ]);

        } catch (PDOException $e) {

            error_log(
                sprintf(
                    "[%s] Erreur écriture PERSONNE (personne:{$personne->getMail()}) : %s",
                    date(DbManager::DATE_FORMAT),
                    $e->getMessage()
                )
            );

            throw new DatabaseWriteException(
                "Erreur impossible d'insérer la personne",
                0,
                $e
            );
        }
    }

    #endregion

    #endregion

    #region UPDATE

    #endregion

    #region DELETE

    #endregion
}
