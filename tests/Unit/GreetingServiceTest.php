<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\GreetingService;
use PHPUnit\Framework\TestCase;

final class GreetingServiceTest extends TestCase
{
    /** Comprueba el saludo y sus transformaciones para un idioma válido. */
    public function testReturnsGreetingForSupportedLanguage(): void
    {
        $service = new GreetingService();

        $result = $service->getByLanguageCode('es');

        self::assertSame([
            'codigo' => 'es',
            'idioma' => 'Español',
            'saludo' => [
                'original' => 'Hola mundo',
                'minusculas' => 'hola mundo',
                'titulo' => 'Hola Mundo',
                'mayusculas' => 'HOLA MUNDO',
            ],
        ], $result);
    }

    /** Comprueba que un código de idioma no admitido devuelve null. */
    public function testReturnsNullForUnsupportedLanguage(): void
    {
        $service = new GreetingService();

        self::assertNull($service->getByLanguageCode('xx'));
    }

    /** Comprueba que el código de idioma se normaliza a minúsculas. */
    public function testNormalizesUppercaseLanguageCode(): void
    {
        $service = new GreetingService();

        $result = $service->getByLanguageCode('ES');

        self::assertNotNull($result);
        self::assertSame('es', $result['codigo']);
    }

    /** Comprueba que se eliminan los espacios al principio y al final del código. */
    public function testTrimsWhitespaceAroundLanguageCode(): void
    {
        $service = new GreetingService();

        $result = $service->getByLanguageCode(' ES ');

        self::assertNotNull($result);
        self::assertSame('es', $result['codigo']);
    }

    /** Comprueba la lista completa de idiomas admitidos y su orden. */
    public function testReturnsSupportedLanguages(): void
    {
        $service = new GreetingService();

        self::assertSame([
            ['codigo' => 'es', 'idioma' => 'Español'],
            ['codigo' => 'ca', 'idioma' => 'Català'],
            ['codigo' => 'eu', 'idioma' => 'Euskara'],
            ['codigo' => 'gl', 'idioma' => 'Galego'],
            ['codigo' => 'va', 'idioma' => 'Valencià'],
            ['codigo' => 'de', 'idioma' => 'Deutsch'],
            ['codigo' => 'en', 'idioma' => 'English'],
            ['codigo' => 'fr', 'idioma' => 'Français'],
            ['codigo' => 'it', 'idioma' => 'Italiano'],
            ['codigo' => 'pt', 'idioma' => 'Português'],
        ], $service->getSupportedLanguages());
    }

    /** Comprueba que las transformaciones conservan correctamente los caracteres acentuados. */
    public function testTransformsAccentedGreetingCorrectly(): void
    {
        $service = new GreetingService();

        $result = $service->getByLanguageCode('pt');

        self::assertNotNull($result);
        self::assertSame([
            'original' => 'Olá mundo',
            'minusculas' => 'olá mundo',
            'titulo' => 'Olá Mundo',
            'mayusculas' => 'OLÁ MUNDO',
        ], $result['saludo']);
    }
}
