<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\BDD\DbManager;
use App\BDD\exception\DatabaseReadException;
use App\enums\DevisFormTypeEnum;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests d'intégration de DbManager pour la table `type_projet` :
 * - findAllTypeProjet()
 * - findTypeProjetByCode()
 *
 * Rappel schéma : type_projet(code VARCHAR(20) PK, libelle VARCHAR(50)
 * NOT NULL, poidsBase DECIMAL(15,2) NOT NULL, tauxJournalier
 * DECIMAL(10,2) NOT NULL, pagesIncluses SMALLINT UNSIGNED DEFAULT
 * NULL, poidsParPage DECIMAL(15,2) DEFAULT NULL).
 *
 * Contrairement à OPTION/PERSONNE/CONTACT_FORM, `type_projet` est un
 * catalogue de référence maintenu directement en base (jamais
 * alimenté par l'application) : DbManager n'expose donc aucune
 * méthode d'insertion. Les tests "happy path" lisent par conséquent
 * directement les trois types de projet réels du jeu de données de
 * démonstration ('vitrine', 'commerce', 'webApp') plutôt que
 * d'insérer leurs propres lignes.
 *
 * C'est précisément ce test qui aurait immédiatement détecté, sans
 * passer par /devis.php ni par un navigateur, le bug de production
 * initial (ProjetTypeManager appelant des méthodes de DbManager
 * inexistantes) : findAllTypeProjet()/findTypeProjetByCode() y sont
 * exercées contre une vraie base de données.
 */
#[CoversClass(DbManager::class)]
#[Group('integration')]
final class TypeProjetIntegrationTest extends AbstractDatabaseIntegrationTestCase
{
    #region findAllTypeProjet()

    /**
     * Objectif : vérifier que findAllTypeProjet() retourne bien les
     * trois types de projet du catalogue de référence, correctement
     * hydratés (code, libellé).
     *
     * Risque couvert : requête SQL cassée (casse de table incorrecte,
     * nom de colonne erroné) ou méthode DbManager mal nommée au
     * niveau de ProjetTypeManager (régression du bug de production).
     */
    public function testFindAllTypeProjetContainsTheThreeReferenceTypes(): void
    {
        $types = $this->dbManager->findAllTypeProjet();

        $codes = array_map(static fn ($type) => $type->getCode(), $types);

        self::assertContains(DevisFormTypeEnum::vitrine, $codes);
        self::assertContains(DevisFormTypeEnum::commerce, $codes);
        self::assertContains(DevisFormTypeEnum::webApp, $codes);
    }

    /**
     * Objectif : vérifier que findAllTypeProjet() lève une
     * DatabaseReadException si une ligne du catalogue contient un
     * code qui ne correspond à aucun cas de DevisFormTypeEnum.
     *
     * Risque couvert : une ligne de catalogue corrompue ou mal
     * saisie directement en base ferait planter toute la page
     * /devis.php (dégradée via $fatalError) sans message exploitable
     * si ce garde-fou venait à disparaître.
     */
    public function testFindAllTypeProjetThrowsWhenACodeIsInvalid(): void
    {
        $this->insertRawTypeProjet($this->uniqueInvalidTypeProjetCode());

        $this->expectException(DatabaseReadException::class);

        $this->dbManager->findAllTypeProjet();
    }

    #endregion

    #region findTypeProjetByCode()

    /**
     * Objectif : vérifier que findTypeProjetByCode() hydrate
     * correctement le type de projet 'vitrine' du catalogue de
     * référence (code, libellé, et cohérence des deux champs de
     * pagination).
     */
    public function testFindTypeProjetByCodeReturnsMatchingEntityForVitrine(): void
    {
        $result = $this->dbManager->findTypeProjetByCode('vitrine');

        self::assertNotNull($result);
        self::assertSame(DevisFormTypeEnum::vitrine, $result->getCode());
        self::assertNotSame('', $result->getLibelle());
        self::assertGreaterThan(0.0, $result->getPoidsBase());
        self::assertGreaterThan(0.0, $result->getTauxJournalier());

        // pagesIncluses et poidsParPage sont soit tous les deux null,
        // soit tous les deux renseignés (contrainte TypeProjetEntity).
        self::assertSame($result->getPagesIncluses() === null, $result->getPoidsParPage() === null);
    }

    /**
     * Objectif : vérifier qu'une recherche sur un code inexistant
     * renvoie null sans lever d'exception.
     */
    public function testFindTypeProjetByCodeNonExistentCodeReturnsNull(): void
    {
        $result = $this->dbManager->findTypeProjetByCode($this->uniqueInvalidTypeProjetCode());

        self::assertNull($result);
    }

    /**
     * Objectif : vérifier que findTypeProjetByCode() lève une
     * DatabaseReadException si la ligne trouvée contient un code
     * incohérent avec DevisFormTypeEnum (même garde-fou que
     * findAllTypeProjet(), voir ci-dessus).
     */
    public function testFindTypeProjetByCodeThrowsWhenCodeIsInvalid(): void
    {
        $code = $this->insertRawTypeProjet($this->uniqueInvalidTypeProjetCode());

        $this->expectException(DatabaseReadException::class);

        $this->dbManager->findTypeProjetByCode($code);
    }

    #endregion
}
