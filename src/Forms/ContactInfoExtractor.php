<?php

declare(strict_types=1);

namespace App\Forms;

/**
 * Extrait et valide les coordonnées de contact ($_POST) communes au
 * formulaire de devis et au formulaire de contact : bascule
 * particulier/entreprise, nom/prénom ou raison sociale, e-mail,
 * téléphone.
 *
 * Partagée entre DevisFormHandler et ContactFormHandler pour éviter
 * deux copies des mêmes règles de validation à maintenir en
 * parallèle (si l'une diverge de l'autre, les deux formulaires se
 * comporteraient différemment pour des champs pourtant identiques).
 */
final class ContactInfoExtractor
{
    /**
     * @return array{data: array<string,mixed>, errors: array<string,string>}
     */
    public function extract(): array
    {
        $errors = [];
        $data = [
            'email' => '',
            'phone' => null,
            'estMorale' => false,
            'lastname' => null,
            'firstname' => null,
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
}