<?php

declare(strict_types=1);

namespace App\Bootstrap;

use App\BDD\DbConnection;
use App\BDD\DbManager;
use App\BDD\exception\DatabaseConnectionException;
use App\Manager\OptionManager;
use App\Manager\ProjetTypeManager;

/**
 * Point d'entrée unique pour construire les services nécessaires au
 * module devis : connexion à la base de données, couche d'accès aux
 * données (DbManager) et managers métier (OptionManager,
 * ProjetTypeManager).
 *
 * Utilisée par public/devis.php et public/traitementDevis.php afin de
 * ne pas dupliquer la chaîne de construction
 * DbConnection -> DbManager -> Managers dans chaque script d'entrée,
 * et de garantir que les deux points d'entrée du module partagent
 * exactement la même configuration.
 */
final class DevisServices
{
    public function __construct(
        public readonly DbManager $dbManager,
        public readonly OptionManager $optionManager,
        public readonly ProjetTypeManager $projetTypeManager,
    ) {
    }

    /**
     * Construit la connexion à la base de données puis l'ensemble des
     * services métier du module devis, reliés à cette même connexion.
     *
     * @throws DatabaseConnectionException Si la connexion à la base de données échoue
     *                                      (identifiants manquants, serveur injoignable...).
     */
    public static function boot(): self
    {
        $dbManager = new DbManager(DbConnection::create());

        return new self(
            dbManager: $dbManager,
            optionManager: new OptionManager($dbManager),
            projetTypeManager: new ProjetTypeManager($dbManager),
        );
    }
}
