<?php

declare(strict_types=1);

namespace Tests\Unit\entity;

use App\BDD\entity\TypeProjetEntity;
use App\enums\DevisFormTypeEnum;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires de l'entité TypeProjetEntity.
 *
 * Couvre le constructeur, les accesseurs, la validation du libellé
 * (varchar(50), non vide), la validation des champs numériques
 * (poidsBase/tauxJournalier strictement positifs), ainsi que la
 * cohérence des champs de pagination (pagesIncluses/poidsParPage :
 * tous les deux null, ou tous les deux renseignés).
 */
final class TypeProjetEntityTest extends TestCase
{
    public function testConstructorCreatesEntityWithExpectedValues(): void
    {
        $type = new TypeProjetEntity(
            code: DevisFormTypeEnum::vitrine,
            libelle: 'Site vitrine',
            poidsBase: 5.0,
            tauxJournalier: 400.0,
            pagesIncluses: 5,
            poidsParPage: 0.5
        );

        self::assertSame(DevisFormTypeEnum::vitrine, $type->getCode());
        self::assertSame('Site vitrine', $type->getLibelle());
        self::assertSame(5.0, $type->getPoidsBase());
        self::assertSame(400.0, $type->getTauxJournalier());
        self::assertSame(5, $type->getPagesIncluses());
        self::assertSame(0.5, $type->getPoidsParPage());
        self::assertTrue($type->hasPagination());
    }

    public function testPaginationFieldsDefaultToNullWhenNotProvided(): void
    {
        $type = new TypeProjetEntity(
            code: DevisFormTypeEnum::webApp,
            libelle: 'Application web',
            poidsBase: 10.0,
            tauxJournalier: 450.0
        );

        self::assertNull($type->getPagesIncluses());
        self::assertNull($type->getPoidsParPage());
        self::assertFalse($type->hasPagination());
    }

    public function testConstructorThrowsWhenLibelleIsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TypeProjetEntity(
            code: DevisFormTypeEnum::commerce,
            libelle: '',
            poidsBase: 10.0,
            tauxJournalier: 450.0
        );
    }

    public function testConstructorThrowsWhenLibelleIsTooLong(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TypeProjetEntity(
            code: DevisFormTypeEnum::commerce,
            libelle: str_repeat('a', 51),
            poidsBase: 10.0,
            tauxJournalier: 450.0
        );
    }

    public function testConstructorThrowsWhenPoidsBaseIsNotStrictlyPositive(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TypeProjetEntity(
            code: DevisFormTypeEnum::commerce,
            libelle: 'Site e-commerce',
            poidsBase: 0.0,
            tauxJournalier: 450.0
        );
    }

    public function testConstructorThrowsWhenTauxJournalierIsNotStrictlyPositive(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TypeProjetEntity(
            code: DevisFormTypeEnum::commerce,
            libelle: 'Site e-commerce',
            poidsBase: 10.0,
            tauxJournalier: -1.0
        );
    }

    public function testConstructorThrowsWhenOnlyPagesInclusesIsProvided(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TypeProjetEntity(
            code: DevisFormTypeEnum::vitrine,
            libelle: 'Site vitrine',
            poidsBase: 5.0,
            tauxJournalier: 400.0,
            pagesIncluses: 5,
            poidsParPage: null
        );
    }

    public function testConstructorThrowsWhenOnlyPoidsParPageIsProvided(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TypeProjetEntity(
            code: DevisFormTypeEnum::vitrine,
            libelle: 'Site vitrine',
            poidsBase: 5.0,
            tauxJournalier: 400.0,
            pagesIncluses: null,
            poidsParPage: 0.5
        );
    }

    public function testSettersUpdateValues(): void
    {
        $type = new TypeProjetEntity(
            code: DevisFormTypeEnum::vitrine,
            libelle: 'Site vitrine',
            poidsBase: 5.0,
            tauxJournalier: 400.0
        );

        $type->setCode(DevisFormTypeEnum::webApp);
        $type->setLibelle('Application web');
        $type->setPoidsBase(12.0);
        $type->setTauxJournalier(500.0);
        $type->setPagesIncluses(3);
        $type->setPoidsParPage(0.25);

        self::assertSame(DevisFormTypeEnum::webApp, $type->getCode());
        self::assertSame('Application web', $type->getLibelle());
        self::assertSame(12.0, $type->getPoidsBase());
        self::assertSame(500.0, $type->getTauxJournalier());
        self::assertSame(3, $type->getPagesIncluses());
        self::assertSame(0.25, $type->getPoidsParPage());
    }
}
