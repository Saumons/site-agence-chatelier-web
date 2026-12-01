<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require 'vendor/autoload.php';

//$mail = new PHPMailer(true);
//try {
//    // Configuration SMTP
//    $mail->isSMTP();
//    $mail->Host = $_ENV['MAIL_HOST'];
//    $mail->SMTPAuth = true;
//    $mail->Username = $_ENV['MAIL_USERNAME'];
//    $mail->Password = $_ENV['MAIL_PASSWORD'];
//    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//    $mail->Port = (int) $_ENV['MAIL_PORT'];

    // =========================
    // Données de communication
    // =========================

    // Vérification des champs obligatoires communs
    if (
        !isset($_POST['email']) ||
        !isset($_POST['est_morale'])
    ) {
        throw new InvalidArgumentException(
            'Données obligatoires manquantes.'
        );
    }

    // Champs communs
    $email = trim($_POST['email']);
    $phone = isset($_POST['phone'])
        ? trim($_POST['phone'])
        : null;

    // Conversion sécurisée en booléen
    $estMorale = filter_var(
        $_POST['est_morale'],
        FILTER_VALIDATE_BOOLEAN,
        FILTER_NULL_ON_FAILURE
    );

    if ($estMorale === null) {
        throw new InvalidArgumentException(
            'Le champ est_morale est invalide.'
        );
    }

    // =========================
    // Personne physique
    // =========================
    if (!$estMorale) {

        if (!isset($_POST['lastname'])) {
            throw new InvalidArgumentException(
                'Le nom est obligatoire.'
            );
        }

        $lastname = trim($_POST['lastname']);

        $firstname = isset($_POST['firstname'])
            ? trim($_POST['firstname'])
            : null;

        $company = isset($_POST['company'])
            ? trim($_POST['company'])
            : null;

    } else {

        // =========================
        // Personne morale
        // =========================

        if (!isset($_POST['company_name'])) {
            throw new InvalidArgumentException(
                'le nom de votre entreprise est obligatoire.'
            );
        }

        $companyName = trim($_POST['company_name']);
    }
    echo "---------------------------------COMMUN--------------------------------- :".'<br>';
    echo "Tel : ".$phone.'<br>';
    echo "Email : ".$email.'<br>';
    echo "Est morale : ".$estMorale.'<br>';
    echo "---------------------------------Physique--------------------------------- :".'<br>';
    echo "Prenom : ".$lastname.'<br>';
    echo "Nom de famille : ".$lastname.'<br>';
    echo "Nom de l'entreprise (physique) : ".$company.'<br>';
    echo "---------------------------------MORALE--------------------------------- :".'<br>';
    echo "Nom de l'entreprise (Morale) : ".$companyName.'<br>';





//    // Destinataires
//    $mail->setFrom('noreply@monsite.com', 'Mon Site');
//    $mail->addAddress('chatelier-web@outlook.fr', 'Chatelier');
//
//    // Contenu
//    $mail->isHTML(true);
//    $mail->Subject = 'Demande de devis';
//    $mail->Body    = '<h1>Bonjour</h1><p>Ceci est un test automatique.</p>';
//
//    $mail->send();
//    echo 'Message envoyé avec succès !';
//} catch (Exception $e) {
//    echo "Erreur d'envoi : {$mail->ErrorInfo}";
//}
?>

