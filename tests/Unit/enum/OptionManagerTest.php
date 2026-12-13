<?php

declare(strict_types=1);

namespace Tests\Unit\manager;

use App\BDD\DbManager;
use App\Manager\OptionManager;
use InvalidArgumentException;
use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires de OptionManager::validateSelectedOptions().
 *
 * Couvre la validation métier/BDD d'une sélection d'options envoyée
 * par le client : existence en base, correspondance avec le type de
 * projet (y compris les options "transversal", toujours autorisées),
 * et résolution de la quantité (valeur envoyée, valeur par défaut du
 * catalogue, ou ignorée pour une option non quantifiable).
 *
 * DbManager est une classe `final` : PHPUnit ne peut pas la mocker
 * directement (PHP interdit d'étendre une classe `final`). On mocke
 * donc PDO/PDOStatement (non finales) et on construit un véritable
 * DbManager au-dessus.
 */
final class OptionManagerTest extends TestCase
{
    public function testThrowsWhenOptionIdDoesNotExist(): void
    {
        $manager = new OptionManager($this->createDbManager([]));

        $this->expectException(InvalidArgumentException::class);

        $manager->validateSelectedOptions([42], [], 'vitrine');
    }

    public function testThrowsWhenOptionTypeDoesNotMatchProjetTypeAndIsNotTransversal(): void
    {
        $manager = new OptionManager($this->createDbManager([
            1 => $this->makeRow(idOption: 1, type: 'commerce'),
        ]));

        $this->expectException(InvalidArgumentException::class);

        $manager->validateSelectedOptions([1], [], 'vitrine');
    }

    public function testAcceptsOptionWhoseTypeMatchesProjetType(): void
    {
        $manager = new OptionManager($this->createDbManager([
            1 => $this->makeRow(idOption: 1, type: 'vitrine'),
        ]));

        $result = $manager->validateSelectedOptions([1], [], 'vitrine');

        self::assertCount(1, $result);
        self::assertSame(1, $result[0]->getIdOption());
    }

    public function testAcceptsTransversalOptionRegardlessOfProjetType(): void
    {
        $manager = new OptionManager($this->createDbManager([
            1 => $this->makeRow(idOption: 1, type: 'transversal'),
        ]));

        $result = $manager->validateSelectedOptions([1], [], 'commerce');

        self::assertCount(1, $result);
    }

    public function testQuantifiableOptionUsesProvidedQuantity(): void
    {
        $manager = new OptionManager($this->createDbManager([
            1 => $this->makeRow(idOption: 1, type: 'vitrine', compteurParDefaut: 1),
        ]));

        $result = $manager->validateSelectedOptions([1], [1 => 7], 'vitrine');

        self::assertSame(7, $result[0]->getNbAttribut());
    }

    public function testQuantifiableOptionFallsBackToCatalogDefaultWhenQuantityMissing(): void
    {
        $manager = new OptionManager($this->createDbManager([
            1 => $this->makeRow(idOption: 1, type: 'vitrine', compteurParDefaut: 3),
        ]));

        $result = $manager->validateSelectedOptions([1], [], 'vitrine');

        self::assertSame(3, $result[0]->getNbAttribut());
    }

    public function testQuantifiableOptionQuantityIsClampedToAtLeastOne(): void
    {
        $manager = new OptionManager($this->createDbManager([
            1 => $this->makeRow(idOption: 1, type: 'vitrine', compteurParDefaut: 3),
        ]));

        $result = $manager->validateSelectedOptions([1], [1 => 0], 'vitrine');

        self::assertSame(1, $result[0]->getNbAttribut());
    }

    public function testNonQuantifiableOptionIgnoresSubmittedQuantity(): void
    {
        $manager = new OptionManager($this->createDbManager([
            1 => $this->makeRow(idOption: 1, type: 'vitrine', compteurParDefaut: null),
        ]));

        $result = $manager->validateSelectedOptions([1], [1 => 99], 'vitrine');

        self::assertNull($result[0]->getNbAttribut());
    }

    public function testValidatesMultipleOptionsInOrder(): void
    {
        $manager = new OptionManager($this->createDbManager([
            1 => $this->makeRow(idOption: 1, type: 'vitrine'),
            2 => $this->makeRow(idOption: 2, type: 'transversal'),
        ]));

        $result = $manager->validateSelectedOptions([1, 2], [], 'vitrine');

        self::assertCount(2, $result);
        self::assertSame(1, $result[0]->getIdOption());
        self::assertSame(2, $result[1]->getIdOption());
    }

    /**
     * @return array<string,mixed>
     */
    private function makeRow(int $idOption, string $type, ?int $compteurParDefaut = null): array
    {
        return [
            'idOption' => $idOption,
            'nom' => 'Option ' . $idOption,
            'nbJourHomme' => '1.00',
            'type' => $type,
            'compteurParDefaut' => $compteurParDefaut,
        ];
    }

    /**
     * Construit un DbManager réel dont findOptionById() lit, via un
     * PDO/PDOStatement mockés, les lignes indexées par idOption
     * fournies dans $rowsByIdOption (clé absente => option inexistante).
     *
     * @param array<int,array<string,mixed>> $rowsByIdOption
     */
    private function createDbManager(array $rowsByIdOption): DbManager
    {
        $lastParams = null;

        $statement = $this->createMock(PDOStatement::class);
        $statement->method('execute')->willReturnCallback(
            function (array $params = []) use (&$lastParams): bool {
                $lastParams = $params;
                return true;
            }
        );
        $statement->method('fetch')->willReturnCallback(
            function () use (&$lastParams, $rowsByIdOption) {
                $idOption = $lastParams['idOption'] ?? null;
                return $rowsByIdOption[$idOption] ?? false;
            }
        );

        $pdo = $this->createMock(PDO::class);
        $pdo->method('prepare')->willReturn($statement);

        return new DbManager($pdo);
    }
}
