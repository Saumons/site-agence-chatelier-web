<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

use App\BDD\DbConnection;
use App\BDD\DbManager;
use App\BDD\exception\DatabaseException;
use App\Forms\ContactFormHandler;
use App\Forms\exception\FormValidationException;

session_start();

try {
    // Contrairement au devis, seul ce script a besoin d'une connexion
    // BDD pour le module contact (contact.php n'affiche aucun
    // catalogue dynamique) : pas de fabrique centralisée type
    // DevisServices à justifier ici, un seul point de construction.
    $handler = new ContactFormHandler(new DbManager(DbConnection::create()));
    $handler->handle();

    header('Location:'. BASE_URL .'/contactMerci.php');
    exit;

} catch (FormValidationException $e) {
    // Une ou plusieurs erreurs de validation (saisie invalide, ou
    // échec bloquant de l'accusé de réception client — voir
    // ContactFormHandler::handle()) : chaque message est associé à
    // son champ pour un affichage localisé, et la saisie précédente
    // est restituée pour éviter à l'utilisateur de tout retaper.
    $_SESSION['contact_errors'] = $e->getErrors();
    $_SESSION['contact_old_input'] = $_POST;
    header('Location:'. BASE_URL .'/contact.php');
    exit;

} catch (InvalidArgumentException $e) {
    // Erreur de saisie utilisateur hors validation de champ (méthode
    // HTTP invalide...) : message explicite, retour au formulaire.
    $_SESSION['contact_error'] = $e->getMessage();
    header('Location:'. BASE_URL .'/contact.php');
    exit;

} catch (DatabaseException $e) {
    // Erreur technique de la couche d'accès aux données (connexion,
    // lecture ou écriture) : jamais de détail technique exposé au
    // client, toujours loguée côté serveur.
    error_log('[traitementContact] ' . $e->getMessage());
    $_SESSION['contact_error'] = 'Une erreur technique est survenue, merci de réessayer plus tard.';
    header('Location:'. BASE_URL .'/contact.php');
    exit;

} catch (\Throwable $e) {
    // Filet de sécurité pour toute erreur qui ne serait ni une erreur
    // de saisie, ni une erreur identifiée de la couche BDD (ne devrait
    // normalement jamais se produire).
    error_log('[traitementContact] Erreur inattendue : ' . $e->getMessage());
    $_SESSION['contact_error'] = 'Une erreur est survenue, merci de réessayer plus tard.';
    header('Location:'. BASE_URL .'/contact.php');
    exit;
}
