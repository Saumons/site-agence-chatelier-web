<?php

declare(strict_types=1);

namespace Tests\Unit\forms;

use App\BDD\DbManager;
use App\Forms\ContactFormHandler;
use PDO;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * Tests unitaires de ContactFormHandler::extractMessageData() (privée,
 * appelée via Reflection) : validation de l'objet (varchar(75) en
 * base) et du message (obligatoire, borné à 2000 caractères).
 *
 * La validation des coordonnées (nom/prénom, e-mail...) est couverte
 * par ContactInfoExtractorTest, partagée avec le devis.
 */
final class ContactFormHandlerTest extends TestCase
{
    private ContactFormHandler $handler;

    protected function setUp(): void
    {
        // DbManager est `final` : non mockable directement par
        // PHPUnit. Un PDO factice suffit ici, aucune méthode de BDD
        // n'est appelée par extractMessageData() (pure validation).
        $this->handler = new ContactFormHandler(new DbManager($this->createMock(PDO::class)));
    }

    protected function tearDown(): void
    {
        $_POST = [];
    }

    public function testValidSubmissionHasNoErrors(): void
    {
        $_POST = ['objet' => 'Question sur un devis', 'message' => 'Bonjour, ...'];

        ['data' => $data, 'errors' => $errors] = $this->extractMessageData();

        self::assertSame([], $errors);
        self::assertSame('Question sur un devis', $data['objet']);
        self::assertSame('Bonjour, ...', $data['message']);
    }

    public function testEmptyObjetIsReported(): void
    {
        $_POST = ['objet' => '', 'message' => 'Bonjour'];

        ['errors' => $errors] = $this->extractMessageData();

        self::assertSame("L'objet est obligatoire.", $errors['objet']);
    }

    public function testObjetLongerThan75CharsIsReported(): void
    {
        $_POST = ['objet' => str_repeat('a', 76), 'message' => 'Bonjour'];

        ['errors' => $errors] = $this->extractMessageData();

        self::assertArrayHasKey('objet', $errors);
    }

    public function testObjetOfExactly75CharsIsAccepted(): void
    {
        $_POST = ['objet' => str_repeat('a', 75), 'message' => 'Bonjour'];

        ['errors' => $errors] = $this->extractMessageData();

        self::assertArrayNotHasKey('objet', $errors);
    }

    public function testEmptyMessageIsReported(): void
    {
        $_POST = ['objet' => 'Objet', 'message' => '   '];

        ['errors' => $errors] = $this->extractMessageData();

        self::assertSame('Le message est obligatoire.', $errors['message']);
    }

    public function testMessageLongerThan2000CharsIsReported(): void
    {
        $_POST = ['objet' => 'Objet', 'message' => str_repeat('a', 2001)];

        ['errors' => $errors] = $this->extractMessageData();

        self::assertArrayHasKey('message', $errors);
    }

    public function testBothObjetAndMessageErrorsAreCollectedSimultaneously(): void
    {
        $_POST = ['objet' => '', 'message' => ''];

        ['errors' => $errors] = $this->extractMessageData();

        self::assertArrayHasKey('objet', $errors);
        self::assertArrayHasKey('message', $errors);
    }

    /**
     * @return array{data: array<string,string>, errors: array<string,string>}
     */
    private function extractMessageData(): array
    {
        $method = new ReflectionMethod(ContactFormHandler::class, 'extractMessageData');
        $method->setAccessible(true);

        return $method->invoke($this->handler);
    }
}
