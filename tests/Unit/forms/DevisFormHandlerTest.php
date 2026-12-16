<?php

declare(strict_types=1);

namespace Tests\Unit\forms;

use App\BDD\DbManager;
use App\BDD\entity\OptionEntity;
use App\BDD\entity\TypeProjetEntity;
use App\enums\DevisFormTypeEnum;
use App\enums\OptionTypeEnum;
use App\Forms\DevisFormHandler;
use App\Manager\OptionManager;
use App\Manager\ProjetTypeManager;
use PDO;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * Tests unitaires de DevisFormHandler::computeQuoteSummary() (privée,
 * appelée via Reflection). Cette méthode recalcule côté serveur, pour
 * la notification interne, la charge et le prix estimés — elle doit
 * reproduire exactement la formule de calculator.js (poids de base du
 * type + pages au-delà du forfait, linéaire + somme des options,
 * jamais à partir d'une valeur envoyée par le client).
 *
 * Seule cette méthode (pure, sans effet de bord) est testée ici :
 * handle() instancie PHPMailer directement (pas injectable), ce qui
 * empêche un test unitaire de bout en bout sans base de données ni
 * connexion SMTP réelle.
 */
final class DevisFormHandlerTest extends TestCase
{
    private DevisFormHandler $handler;

    protected function setUp(): void
    {
        // DbManager/OptionManager/ProjetTypeManager sont `final` : non
        // mockables directement par PHPUnit. Un PDO factice suffit ici,
        // aucune méthode de BDD n'est appelée par computeQuoteSummary().
        $pdo = $this->createMock(PDO::class);
        $dbManager = new DbManager($pdo);

        $this->handler = new DevisFormHandler(
            $dbManager,
            new OptionManager($dbManager),
            new ProjetTypeManager($dbManager)
        );
    }

    public function testBaseWeightOnlyWhenNoPagesOverageAndNoOptions(): void
    {
        $type = $this->makeType(poidsBase: 5.0, tauxJournalier: 400.0);

        $summary = $this->computeQuoteSummary($type, null, []);

        self::assertSame(5.0, $summary['totalDays']);
        self::assertSame(2000.0, $summary['totalPrice']);
        self::assertStringContainsString('Aucune option sélectionnée.', $summary['linesHtml']);
    }

    public function testExtraPagesAreAddedLinearly(): void
    {
        $type = $this->makeType(
            poidsBase: 5.0,
            tauxJournalier: 400.0,
            pagesIncluses: 5,
            poidsParPage: 0.5
        );

        $summary = $this->computeQuoteSummary($type, 10, []);

        // 5 (base) + (10-5) pages * 0.5 j/h = 7.5
        self::assertSame(7.5, $summary['totalDays']);
        self::assertSame(3000.0, $summary['totalPrice']);
        self::assertStringContainsString('10 pages au total', $summary['linesHtml']);
    }

    public function testNoExtraPagesWhenWithinIncludedQuota(): void
    {
        $type = $this->makeType(
            poidsBase: 5.0,
            tauxJournalier: 400.0,
            pagesIncluses: 5,
            poidsParPage: 0.5
        );

        $summary = $this->computeQuoteSummary($type, 3, []);

        self::assertSame(5.0, $summary['totalDays']);
        self::assertStringNotContainsString('pages au total', $summary['linesHtml']);
    }

    public function testMissingPageCountFallsBackToIncludedQuota(): void
    {
        $type = $this->makeType(
            poidsBase: 5.0,
            tauxJournalier: 400.0,
            pagesIncluses: 5,
            poidsParPage: 0.5
        );

        $summary = $this->computeQuoteSummary($type, null, []);

        self::assertSame(5.0, $summary['totalDays']);
    }

    public function testQuantifiableOptionIsMultipliedByQuantity(): void
    {
        $type = $this->makeType(poidsBase: 5.0, tauxJournalier: 400.0);
        $option = new OptionEntity(
            nom: 'Page supplémentaire',
            nbJourHomme: 0.5,
            type: OptionTypeEnum::vitrine,
            idOption: 1,
            nbAttribut: 4,
            compteurParDefaut: 1
        );

        $summary = $this->computeQuoteSummary($type, null, [$option]);

        // 5 (base) + 0.5 * 4 = 7
        self::assertSame(7.0, $summary['totalDays']);
        self::assertStringContainsString('×4', $summary['linesHtml']);
    }

    public function testNonQuantifiableOptionCountsAsQuantityOne(): void
    {
        $type = $this->makeType(poidsBase: 5.0, tauxJournalier: 400.0);
        $option = new OptionEntity(
            nom: 'Formulaire de contact',
            nbJourHomme: 2.0,
            type: OptionTypeEnum::trans,
            idOption: 2,
            nbAttribut: null,
            compteurParDefaut: null
        );

        $summary = $this->computeQuoteSummary($type, null, [$option]);

        self::assertSame(7.0, $summary['totalDays']);
        self::assertStringNotContainsString('×', $summary['linesHtml']);
    }

    public function testMultipleOptionsAreSummed(): void
    {
        $type = $this->makeType(poidsBase: 5.0, tauxJournalier: 400.0);
        $options = [
            new OptionEntity(
                nom: 'Option A',
                nbJourHomme: 1.0,
                type: OptionTypeEnum::vitrine,
                idOption: 1,
                nbAttribut: 2,
                compteurParDefaut: 1
            ),
            new OptionEntity(
                nom: 'Option B',
                nbJourHomme: 3.0,
                type: OptionTypeEnum::trans,
                idOption: 2,
                nbAttribut: null,
                compteurParDefaut: null
            ),
        ];

        $summary = $this->computeQuoteSummary($type, null, $options);

        // 5 (base) + 1*2 + 3*1 = 10
        self::assertSame(10.0, $summary['totalDays']);
        self::assertSame(4000.0, $summary['totalPrice']);
    }

    /**
     * @param OptionEntity[] $options
     * @return array{totalDays: float, totalPrice: float, linesHtml: string}
     */
    private function computeQuoteSummary(TypeProjetEntity $type, ?int $pageCount, array $options): array
    {
        $method = new ReflectionMethod(DevisFormHandler::class, 'computeQuoteSummary');
        $method->setAccessible(true);

        return $method->invoke($this->handler, $type, $pageCount, $options);
    }

    private function makeType(
        float $poidsBase,
        float $tauxJournalier,
        ?int $pagesIncluses = null,
        ?float $poidsParPage = null
    ): TypeProjetEntity {
        return new TypeProjetEntity(
            code: DevisFormTypeEnum::vitrine,
            libelle: 'Site vitrine',
            poidsBase: $poidsBase,
            tauxJournalier: $tauxJournalier,
            pagesIncluses: $pagesIncluses,
            poidsParPage: $poidsParPage
        );
    }
}
