<?php

/*
 * Copyright 2026 VoroDeveloper
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://apache.org
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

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
            'nombre_castellano' => 'español',
            'territorio' => 'Toda España',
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
        self::assertNull($service->getByLanguageCode('ar'));
    }

    /** Comprueba que el código de idioma se normaliza a minúsculas. */
    public function testNormalizesUppercaseLanguageCode(): void
    {
        $service = new GreetingService();

        $result = $service->getByLanguageCode('ES');

        self::assertNotNull($result);
        self::assertSame('es', $result['codigo']);
    }

    /** Comprueba que los metadatos de una variante regional se devuelven correctamente. */
    public function testReturnsRegionalVariantMetadata(): void
    {
        $service = new GreetingService();

        $result = $service->getByLanguageCode('eu-biscayan');

        self::assertNotNull($result);
        self::assertSame('Bizkaiera', $result['idioma']);
        self::assertSame('Bizkaia', $result['territorio']);
        self::assertNotNull($result['saludo']);
        self::assertSame(
            ['codigo', 'idioma', 'nombre_castellano', 'territorio', 'saludo'],
            array_keys($result)
        );
    }

    /** Comprueba que la entrada personalizada de valenciano sigue disponible. */
    public function testUsesRegisteredValencianTagInsteadOfLegacyCode(): void
    {
        $service = new GreetingService();

        $result = $service->getByLanguageCode('ca-valencia');

        self::assertNotNull($result);
        self::assertSame('Valencià', $result['idioma']);
        self::assertSame('valenciano', $result['nombre_castellano']);
        self::assertNull($service->getByLanguageCode('va'));
    }

    /** Comprueba que se aceptan códigos ISO 639-3 y etiquetas regionales. */
    public function testSupportsAdditionalLanguageAndVariantCodes(): void
    {
        $service = new GreetingService();

        $asturian = $service->getByLanguageCode('AST');
        $valencian = $service->getByLanguageCode('CA-VALENCIA');
        $officialAranese = $service->getByLanguageCode('OC-ARANES');
        $biscayan = $service->getByLanguageCode('EU-BISCAYAN');

        self::assertNotNull($asturian);
        self::assertNotNull($valencian);
        self::assertNotNull($officialAranese);
        self::assertNotNull($biscayan);
        self::assertSame('ast', $asturian['codigo']);
        self::assertSame('ca-valencia', $valencian['codigo']);
        self::assertSame('oc-aranes', $officialAranese['codigo']);
        self::assertSame('eu-biscayan', $biscayan['codigo']);
        self::assertNull($service->getByLanguageCode('oc-x-aranes'));
        self::assertNull($service->getByLanguageCode('oc-aranes-grclass'));
        self::assertNull($service->getByLanguageCode('oc-aranes-grmistr'));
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

        $supported = $service->getSupportedLanguages();

        self::assertCount(38, $supported);
        self::assertSame([
            'codigo' => 'an',
            'idioma' => 'Aragonés',
            'nombre_castellano' => 'aragonés',
            'territorio' => 'Aragón',
        ], $supported[0]);
        self::assertSame([
            'codigo' => 'pt-x-olivenza',
            'idioma' => 'Português oliventino',
            'nombre_castellano' => 'portugués oliventino',
            'territorio' => 'Olivenza, Extremadura',
        ], $supported[array_key_last($supported)]);
        self::assertNotContains('en', array_column($supported, 'codigo'));
        self::assertNotContains('va', array_column($supported, 'codigo'));
        self::assertNotContains('xib', array_column($supported, 'codigo'));
        self::assertNotContains('csc', array_column($supported, 'codigo'));
        self::assertNotContains('es-x-silbo', array_column($supported, 'codigo'));
        self::assertContains('ast', array_column($supported, 'codigo'));
        self::assertContains('ca-valencia', array_column($supported, 'codigo'));
        self::assertContains('eu-biscayan', array_column($supported, 'codigo'));
        self::assertContains('oc-aranes', array_column($supported, 'codigo'));
        self::assertNotContains('oc-aranes-grclass', array_column($supported, 'codigo'));
        self::assertNotContains('oc-aranes-grmistr', array_column($supported, 'codigo'));
    }

    /** Comprueba que el catálogo incluye metadatos válidos en todas sus entradas. */
    public function testLanguageCatalogIsWellFormed(): void
    {
        $languages = require __DIR__ . '/../../src/Config/languages.php';
        $codes = array_keys($languages);

        self::assertCount(38, $languages);
        self::assertSame(
            ['an', 'ca', 'es', 'eu', 'gl', 'oc'],
            array_slice($codes, 0, 6)
        );
        self::assertSame(
            ['ast', 'ext', 'fax', 'lad', 'rif', 'rmq'],
            array_slice($codes, 6, 6)
        );
        self::assertSame(
            ['ca-valencia', 'eu-biscayan', 'oc-aranes'],
            array_slice($codes, 12, 3)
        );
        $privateCodes = array_slice($codes, 15);
        $sortedPrivateCodes = $privateCodes;
        sort($sortedPrivateCodes, SORT_STRING);
        self::assertSame($sortedPrivateCodes, $privateCodes);
        self::assertNotEmpty($privateCodes);
        foreach ($privateCodes as $code) {
            self::assertStringContainsString('-x-', $code);
        }
        self::assertContains('ca-valencia', $codes);
        self::assertNotContains('va', $codes);
        self::assertNotContains('oc-x-aranes', $codes);

        foreach ($languages as $code => $language) {
            self::assertMatchesRegularExpression('/^[a-z]{2,3}(?:-[a-z0-9]{2,8}|-x(?:-[a-z0-9]{1,8})+)*$/', $code);
            self::assertSame(
                ['idioma', 'nombre_castellano', 'saludo', 'territorio'],
                array_keys($language)
            );
            self::assertNotSame('', $language['idioma']);
            self::assertNotSame('', $language['nombre_castellano']);
            self::assertIsString($language['saludo']);
            self::assertNotSame('', $language['saludo']);
            self::assertNotSame('', $language['territorio']);
        }
    }

    /** Comprueba que las transformaciones conservan correctamente los caracteres acentuados. */
    public function testTransformsAccentedGreetingCorrectly(): void
    {
        $service = new GreetingService();

        $result = $service->getByLanguageCode('ca');

        self::assertNotNull($result);
        self::assertSame([
            'original' => 'Hola món',
            'minusculas' => 'hola món',
            'titulo' => 'Hola Món',
            'mayusculas' => 'HOLA MÓN',
        ], $result['saludo']);
    }
}
