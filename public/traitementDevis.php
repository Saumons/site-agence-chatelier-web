<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

use App\BDD\exception\DatabaseException;
use App\Bootstrap\DevisServices;
use App\Forms\DevisFormHandler;
use App\Forms\exception\FormValidationException;

session_start();

try {
    $services = DevisServices::boot();

    $handler = new DevisFormHandler(
        $services->dbManager,
        $services->optionManager,
        $services->projetTypeManager
    );
    $handler->handle();

    header('Location:'.BASE_URL . '/devisMerci.php');
    exit;

} catch (FormValidationException $e) {
    // Une ou plusieurs erreurs de validation (saisie invalide, ou
    // échec bloquant de l'accusé de réception client — voir
    // DevisFormHandler::handle()) : chaque message est associé à son
    // champ pour un affichage localisé, et la saisie précédente est
    // restituée pour éviter à l'utilisateur de tout retaper.
    $_SESSION['devis_errors'] = $e->getErrors();
    $_SESSION['devis_old_input'] = $_POST;
    header('Location:'.BASE_URL . '/devis.php');
    exit;

} catch (InvalidArgumentException $e) {
    // Erreur de saisie utilisateur (format invalide, option inconnue,
    // falsification DevTools...) : message explicite, retour au
    // formulaire plutôt qu'une page blanche ou une erreur fatale.
    $_SESSION['devis_error'] = $e->getMessage();
    header('Location:'.BASE_URL . '/devis.php');
    exit;

} catch (DatabaseException $e) {
    // Erreur technique de la couche d'accès aux données (connexion,
    // lecture ou écriture) : jamais de détail technique exposé au
    // client, toujours loguée côté serveur. Message distinct d'une
    // erreur de saisie pour ne pas laisser croire à l'utilisateur que
    // sa soumission était invalide. Si la base reste indisponible,
    // devis.php affichera de toute façon sa propre page de repli
    // ($fatalError) au rechargement : ce message ne sera visible que
    // si la base redevient disponible entre-temps.
    error_log('[traitementDevis] ' . $e->getMessage());
    $_SESSION['devis_error'] = 'Une erreur technique est survenue, merci de réessayer plus tard.';
    header('Location:' .BASE_URL .'/devis.php');
    exit;

} catch (\Throwable $e) {
    // Filet de sécurité pour toute erreur qui ne serait ni une erreur
    // de saisie, ni une erreur identifiée de la couche BDD (ne devrait
    // normalement jamais se produire).
    error_log('[traitementDevis] Erreur inattendue : ' . $e->getMessage());
    $_SESSION['devis_error'] = 'Une erreur est survenue, merci de réessayer plus tard.';
    header('Location:'.BASE_URL . '/devis.php');
    exit;
}
