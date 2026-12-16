<?php

declare(strict_types=1);

namespace Tests\Unit\manager;

use App\BDD\DbManager;
use App\Manager\ProjetTypeManager;
use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires de ProjetTypeManager.
 *
 * DbManager est une classe `final` : PHPUnit ne peut pas la mocker
 * directement (PHP interdit d'étendre une classe `final`). On mocke
 * donc PDO/PDOStatement (non finales) et on construit un véritable
 * DbManager au-dessus, ce qui a l'avantage d'exercer le code réel de
 * ProjetTypeManager ET de DbManager.
 *
 * C'est précisément l'absence de ce type de test qui a laissé passer
 * en production un appel à des méthodes de DbManager inexistantes
 * (findAllProjectType/findProjectTypeByCode au lieu de
 * findAllTypeProjet/findTypeProjetByCode) : si le nommage venait à
 * diverger de nouveau, ces tests échoueraient immédiatement avec une
 * erreur PHP explicite ("Call to undefined method"), sans base de
 * données.
 */
final class ProjetTypeManagerTest extends TestCase
{
    public function testFindAllReturnsHydratedTypeProjetEntities(): void
    {
        $manager = new ProjetTypeManager($this->createDbManager(
            fetchAllRows: [
                [
                    'code' => 'vitrine',
                    'libelle' => 'Site vitrine',
                    'poidsBase' => '5.00',
                    'tauxJournalier' => '400.00',
                    'pagesIncluses' => '5',
                    'poidsParPage' => '0.50',
                ],
            ]
        ));

        $result = $manager->findAll();

        self::assertCount(1, $result);
        self::assertSame('vitrine', $result[0]->getCode()->value);
        self::assertSame('Site vitrine', $result[0]->getLibelle());
        self::assertSame(5.0, $result[0]->getPoidsBase());
    }

    public function testFindAllReturnsEmptyArrayWhenNoRows(): void
    {
        $manager = new ProjetTypeManager($this->createDbManager(fetchAllRows: []));

        self::assertSame([], $manager->findAll());
    }

    public function testFindByCodeReturnsHydratedEntityWhenFound(): void
    {
        $manager = new ProjetTypeManager($this->createDbManager(
            fetchRow: [
                'code' => 'commerce',
                'libelle' => 'Site e-commerce',
                'poidsBase' => '10.00',
                'tauxJournalier' => '450.00',
                'pagesIncluses' => null,
                'poidsParPage' => null,
            ]
        ));

        $result = $manager->findByCode('commerce');

        self::assertNotNull($result);
        self::assertSame('commerce', $result->getCode()->value);
    }

    public function testFindByCodeReturnsNullWhenNotFound(): void
    {
        $manager = new ProjetTypeManager($this->createDbManager(fetchRow: false));

        self::assertNull($manager->findByCode('inconnu'));
    }

    public function testExistsReturnsTrueWhenTypeProjetFound(): void
    {
        $manager = new ProjetTypeManager($this->createDbManager(
            fetchRow: [
                'code' => 'webApp',
                'libelle' => 'Application web',
                'poidsBase' => '15.00',
                'tauxJournalier' => '500.00',
                'pagesIncluses' => null,
                'poidsParPage' => null,
            ]
        ));

        self::assertTrue($manager->exists('webApp'));
    }

    public function testExistsReturnsFalseWhenTypeProjetNotFound(): void
    {
        $manager = new ProjetTypeManager($this->createDbManager(fetchRow: false));

        self::assertFalse($manager->exists('inconnu'));
    }

    /**
     * @param array<int,array<string,mixed>>|null $fetchAllRows Résultat simulé de fetchAll() (findAllTypeProjet).
     * @param array<string,mixed>|false|null $fetchRow Résultat simulé de fetch() (findTypeProjetByCode).
     */
    private function createDbManager(?array $fetchAllRows = null, array|false|null $fetchRow = null): DbManager
    {
        $statement = $this->createMock(PDOStatement::class);
        $statement->method('execute')->willReturn(true);

        if ($fetchAllRows !== null) {
            $statement->method('fetchAll')->willReturn($fetchAllRows);
        }

        if ($fetchRow !== null) {
            $statement->method('fetch')->willReturn($fetchRow);
        }

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($statement);

        return new DbManager($pdo);
    }
}
