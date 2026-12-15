<?php

declare(strict_types=1);

namespace Tests\Unit\forms;

use App\Forms\ContactInfoExtractor;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires de ContactInfoExtractor, partagée entre
 * DevisFormHandler et ContactFormHandler. Couvre la bascule
 * particulier/entreprise, et la validation de chaque champ,
 * indépendamment les unes des autres (toutes les erreurs sont
 * collectées, jamais d'arrêt à la première rencontrée).
 */
final class ContactInfoExtractorTest extends TestCase
{
    protected function tearDown(): void
    {
        $_POST = [];
    }

    public function testValidParticulierSubmissionHasNoErrors(): void
    {
        $_POST = [
            'contact_type' => 'particulier',
            'lastname' => 'Dupont',
            'firstname' => 'Jean',
            'email' => 'jean.dupont@exemple.fr',
            'phone' => '0102030405',
        ];

        ['data' => $data, 'errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertSame([], $errors);
        self::assertFalse($data['estMorale']);
        self::assertSame('Dupont', $data['lastname']);
        self::assertSame('Jean', $data['firstname']);
        self::assertSame('jean.dupont@exemple.fr', $data['email']);
        self::assertSame('0102030405', $data['phone']);
        self::assertNull($data['companyName']);
    }

    public function testValidEntrepriseSubmissionHasNoErrors(): void
    {
        $_POST = [
            'contact_type' => 'entreprise',
            'company_name' => 'Acme SARL',
            'email' => 'contact@acme.fr',
        ];

        ['data' => $data, 'errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertSame([], $errors);
        self::assertTrue($data['estMorale']);
        self::assertSame('Acme SARL', $data['companyName']);
        self::assertNull($data['lastname']);
        self::assertNull($data['firstname']);
    }

    public function testMissingContactTypeIsReported(): void
    {
        $_POST = ['email' => 'jean@exemple.fr'];

        ['errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertArrayHasKey('contact_type', $errors);
    }

    public function testInvalidContactTypeSkipsBranchSpecificValidation(): void
    {
        $_POST = ['contact_type' => 'robot', 'email' => 'jean@exemple.fr'];

        ['errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertArrayHasKey('contact_type', $errors);
        // Ni la branche particulier ni la branche entreprise n'ont de
        // sens si contact_type lui-même n'a pas pu être déterminé.
        self::assertArrayNotHasKey('lastname', $errors);
        self::assertArrayNotHasKey('company_name', $errors);
    }

    public function testEmptyEmailIsReported(): void
    {
        $_POST = ['contact_type' => 'particulier', 'lastname' => 'D', 'firstname' => 'J', 'email' => ''];

        ['errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertSame("L'adresse e-mail est obligatoire.", $errors['email']);
    }

    public function testMalformedEmailIsReported(): void
    {
        $_POST = ['contact_type' => 'particulier', 'lastname' => 'D', 'firstname' => 'J', 'email' => 'pas-un-email'];

        ['errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertSame("L'adresse e-mail est invalide.", $errors['email']);
    }

    public function testTooLongPhoneIsReported(): void
    {
        $_POST = [
            'contact_type' => 'particulier',
            'lastname' => 'D',
            'firstname' => 'J',
            'email' => 'j@exemple.fr',
            'phone' => str_repeat('0', 31),
        ];

        ['errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertArrayHasKey('phone', $errors);
    }

    public function testEmptyPhoneIsAllowedAndNormalizedToNull(): void
    {
        $_POST = ['contact_type' => 'particulier', 'lastname' => 'D', 'firstname' => 'J', 'email' => 'j@exemple.fr'];

        ['data' => $data, 'errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertArrayNotHasKey('phone', $errors);
        self::assertNull($data['phone']);
    }

    public function testMissingLastnameAndFirstnameAreBothReportedSimultaneously(): void
    {
        $_POST = ['contact_type' => 'particulier', 'email' => 'j@exemple.fr'];

        ['errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertArrayHasKey('lastname', $errors);
        self::assertArrayHasKey('firstname', $errors);
    }

    public function testMissingCompanyNameIsReportedForEntreprise(): void
    {
        $_POST = ['contact_type' => 'entreprise', 'email' => 'j@exemple.fr'];

        ['errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertArrayHasKey('company_name', $errors);
    }

    public function testAllErrorsAreCollectedSimultaneouslyNotJustTheFirstOne(): void
    {
        $_POST = ['contact_type' => 'particulier', 'email' => 'pas-un-email'];

        ['errors' => $errors] = (new ContactInfoExtractor())->extract();

        self::assertArrayHasKey('lastname', $errors);
        self::assertArrayHasKey('firstname', $errors);
        self::assertArrayHasKey('email', $errors);
    }
}