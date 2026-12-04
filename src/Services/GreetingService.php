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

namespace App\Services;

final class GreetingService
{
    /** @var array<string, array{idioma: string, nombre_castellano: string, saludo: string, territorio: string}> */
    private array $languages;

    public function __construct()
    {
        $this->languages = require __DIR__ . '/../Config/languages.php';
    }

    /**
     * @return array{
     *     codigo: string,
     *     idioma: string,
     *     nombre_castellano: string,
     *     territorio: string,
     *     saludo: array{
     *         original: string,
     *         minusculas: string,
     *         titulo: string,
     *         mayusculas: string
     *     }
     * }|null
     */
    public function getByLanguageCode(string $languageCode): ?array
    {
        $normalizedCode = strtolower(trim($languageCode));

        if (!isset($this->languages[$normalizedCode])) {
            return null;
        }

        $language = $this->languages[$normalizedCode];
        $baseGreeting = $language['saludo'];

        return [
            'codigo' => $normalizedCode,
            'idioma' => $language['idioma'],
            'nombre_castellano' => $language['nombre_castellano'],
            'territorio' => $language['territorio'],
            'saludo' => [
                'original' => $baseGreeting,
                'minusculas' => mb_strtolower($baseGreeting, 'UTF-8'),
                'titulo' => mb_convert_case($baseGreeting, MB_CASE_TITLE, 'UTF-8'),
                'mayusculas' => mb_strtoupper($baseGreeting, 'UTF-8'),
            ],
        ];
    }

    /**
     * @return list<array{codigo: string, idioma: string, nombre_castellano: string, territorio: string}>
     */
    public function getSupportedLanguages(): array
    {
        $supported = [];

        foreach ($this->languages as $code => $info) {
            $supported[] = [
                'codigo' => $code,
                'idioma' => $info['idioma'],
                'nombre_castellano' => $info['nombre_castellano'],
                'territorio' => $info['territorio'],
            ];
        }

        return $supported;
    }
}
