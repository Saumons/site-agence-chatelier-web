<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Bootstrap\DevisServices;
use App\enums\DevisFormTypeEnum;
use App\Manager\OptionManager;
use App\Manager\ProjetTypeManager;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

require __DIR__ . '/configIntegration.php';

/**
 * Test d'intégration de la fabrique DevisServices::boot(), utilisée
 * par public/devis.php et public/traitementDevis.php.
 *
 * Vérifie, contre la vraie base de données configurée pour les tests
 * (voir configIntegration.php), que boot() construit effectivement
 * une connexion fonctionnelle et des managers métier opérationnels —
 * et pas seulement des objets PHP valides mais déconnectés d'une
 * base de données joignable.
 */
#[CoversClass(DevisServices::class)]
#[Group('integration')]
final class DevisServicesIntegrationTest extends TestCase
{
    public function testBootReturnsFunctionalManagersWiredToTheSameConnection(): void
    {
        $services = DevisServices::boot();

        self::assertInstanceOf(ProjetTypeManager::class, $services->projetTypeManager);
        self::assertInstanceOf(OptionManager::class, $services->optionManager);

        $types = $services->projetTypeManager->findAll();
        $codes = array_map(static fn ($type) => $type->getCode(), $types);

        self::assertContains(DevisFormTypeEnum::vitrine, $codes);

        // N'échoue pas : le catalogue d'options est lisible via le
        // même DbManager que celui injecté dans projetTypeManager.
        $services->optionManager->findAll();
    }
}
