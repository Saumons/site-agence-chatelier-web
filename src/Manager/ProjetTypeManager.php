<?php

namespace App\Manager;

use App\BDD\DbManager;
use App\BDD\entity\TypeProjetEntity;

/**
 * Couche métier au-dessus de DbManager pour les types de projet.
 *
 * La base de données (table `type_projet`) est l'unique source de
 * vérité pour les types de projet proposés dans le formulaire de
 * devis ('vitrine', 'commerce', 'webApp').
 */
final class ProjetTypeManager
{
    public function __construct(private readonly DbManager $dbManager)
    {
    }

    /** @return TypeProjetEntity[] */
    public function findAll(): array
    {
        return $this->dbManager->findAllTypeProjet();
    }

    public function findByCode(string $code): ?TypeProjetEntity
    {
        return $this->dbManager->findTypeProjetByCode($code);
    }

    /**
     * Valide qu'un code de type de projet existe réellement en base.
     * Utilisée par DevisFormHandler pour rejeter un type de projet
     * invalide ou falsifié côté client, à la place d'une liste de
     * valeurs codée en dur.
     */
    public function exists(string $code): bool
    {
        return $this->findByCode($code) !== null;
    }
}
