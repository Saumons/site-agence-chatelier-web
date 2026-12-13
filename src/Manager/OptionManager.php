<?php

namespace App\Manager;

use App\BDD\DbManager;
use App\BDD\entity\OptionEntity;
use App\enums\OptionTypeEnum;
use InvalidArgumentException;

/**
 * Couche métier au-dessus de DbManager pour tout ce qui concerne les
 * options : lecture du catalogue pour l'API publique, et validation
 * serveur d'une soumission de formulaire de devis.
 *
 * Répartition des responsabilités avec DevisFormHandler :
 *  - DevisFormHandler::extractDevisData() ne fait QUE de la validation
 *    de FORMAT (entiers positifs, bornes, structure des tableaux).
 *  - OptionManager::validateSelectedOptions() ne fait QUE de la
 *    validation MÉTIER/BDD (l'option existe-t-elle ? correspond-elle
 *    au type de projet ? la quantité est-elle pertinente ?).
 */
final class OptionManager
{
    public function __construct(private readonly DbManager $dbManager)
    {
    }

    /**
     * Catalogue complet, pour l'endpoint public /api/options.php.
     *
     * @return OptionEntity[]
     */
    public function findAll(): array
    {
        return $this->dbManager->findAllOption();
    }

    public function selectOptionById(int $idOption): ?OptionEntity
    {
        return $this->dbManager->findOptionById($idOption);
    }

    /**
     * Valide une liste d'identifiants d'options (déjà nettoyés en amont
     * par DevisFormHandler : entiers positifs, dédupliqués) contre la
     * base de données et le type de projet soumis.
     *
     * Ne fait JAMAIS confiance au client :
     *  - un id qui n'existe pas en base => rejeté (exception)
     *  - une option dont le type ne correspond ni au type de projet
     *    soumis, ni à "transversal" => rejetée (exception)
     *  - une quantité envoyée pour une option non quantifiable en base
     *    (compteurParDefaut catalogue null) => silencieusement ignorée,
     *    jamais appliquée (ce n'est pas une erreur bloquante : ça ne
     *    change rien au résultat de l'ignorer)
     *  - une quantité absente pour une option quantifiable => la
     *    valeur par défaut du catalogue (compteurParDefaut) est
     *    utilisée, plutôt qu'une valeur arbitraire
     *
     * @param int[] $optionIds Identifiants déjà validés comme entiers positifs.
     * @param array<int,int> $optionQuantities Quantités déjà validées (idOption => quantité).
     * @param string $projetType Type de projet déjà validé en amont ('vitrine'|'commerce'|'webApp').
     * @return OptionEntity[] Options prêtes à être attachées à un DevisFormEntity
     *                        via addOption(), puis insérées par DbManager::insertDevisForm().
     * @throws InvalidArgumentException si une option n'existe pas ou ne correspond pas au type de projet.
     */
    public function validateSelectedOptions(
        array $optionIds,
        array $optionQuantities,
        string $projetType
    ): array {
        $validated = [];

        foreach ($optionIds as $idOption) {
            $catalogOption = $this->selectOptionById($idOption);

            if ($catalogOption === null) {
                throw new InvalidArgumentException(
                    sprintf("L'option %d n'existe pas.", $idOption)
                );
            }

            $isAllowed =
                $catalogOption->getType() === OptionTypeEnum::trans
                || $catalogOption->getType()->value === $projetType;

            if (!$isAllowed) {
                throw new InvalidArgumentException(
                    sprintf("L'option %d ne correspond pas au type de projet.", $idOption)
                );
            }

            $quantity = null;

            if ($catalogOption->getCompteurParDefaut() !== null) {
                $quantity = max(
                    1,
                    $optionQuantities[$idOption] ?? $catalogOption->getCompteurParDefaut()
                );
            }

            // Reconstruction d'une OptionEntity "liée à ce devis" : même
            // option du catalogue, mais nbAttribut porte désormais la
            // quantité validée pour CE devis (jamais compteurParDefaut
            // tel quel, jamais une valeur arbitraire envoyée par le
            // client pour une option non quantifiable).
            $validated[] = new OptionEntity(
                nom: $catalogOption->getNom(),
                nbJourHomme: $catalogOption->getNbJourHomme(),
                type: $catalogOption->getType(),
                nbAttribut: $quantity,
                idOption: $catalogOption->getIdOption()
            );
        }

        return $validated;
    }
}
