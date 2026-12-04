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

return [
    // Códigos ISO 639-1 de dos caracteres en orden alfabético (6 idiomas)
    'an'             => ['idioma' => 'Aragonés',               'nombre_castellano' => 'aragonés',              'saludo' => 'Ola mundo',     'territorio' => 'Aragón'],
    'ca'             => ['idioma' => 'Català',                 'nombre_castellano' => 'catalán',               'saludo' => 'Hola món',      'territorio' => 'Cataluña, Islas Baleares y partes de Aragón'],
    'es'             => ['idioma' => 'Español',                'nombre_castellano' => 'español',               'saludo' => 'Hola mundo',    'territorio' => 'Toda España'],
    'eu'             => ['idioma' => 'Euskara',                'nombre_castellano' => 'euskera',               'saludo' => 'Kaixo mundua',  'territorio' => 'País Vasco y zonas vascófonas de Navarra'],
    'gl'             => ['idioma' => 'Galego',                 'nombre_castellano' => 'gallego',               'saludo' => 'Ola mundo',     'territorio' => 'Galicia y zonas limítrofes'],
    'oc'             => ['idioma' => 'Occitan',                'nombre_castellano' => 'occitano',              'saludo' => 'Bon jorn, mon', 'territorio' => 'Valle de Arán, Cataluña'],

    // Códigos ISO 639-3 de tres caracteres, en orden alfabético (6 idiomas)
    'ast'            => ['idioma' => 'Asturianu',              'nombre_castellano' => 'asturiano',             'saludo' => 'Hola mundu',    'territorio' => 'Asturias y áreas limítrofes'],
    'ext'            => ['idioma' => 'Estremeñu',              'nombre_castellano' => 'extremeño',             'saludo' => 'Ola mundu',     'territorio' => 'Noroeste de Extremadura'],
    'fax'            => ['idioma' => 'A Fala',                 'nombre_castellano' => 'fala',                  'saludo' => 'Ola mundu',     'territorio' => 'Valle de Jálama, Extremadura'],
    'lad'            => ['idioma' => 'Djudeo-espanyol',        'nombre_castellano' => 'Judeoespañol (ladino)', 'saludo' => 'Ola mundo',     'territorio' => 'Vinculado históricamente a las comunidades sefardíes'],
    'rif'            => ['idioma' => 'Tarifit',                'nombre_castellano' => 'tarifit',               'saludo' => 'Azul i umaḍal', 'territorio' => 'Melilla'],
    'rmq'            => ['idioma' => 'Caló',                   'nombre_castellano' => 'caló',                  'saludo' => 'Sastipén',      'territorio' => 'Comunidades romaníes de España'],

    // Etiquetas de variantes definidas en RFC 5646 (BCP 47) registradas en IANA, en orden alfabético (3 idiomas)
    'ca-valencia'    => ['idioma' => 'Valencià',               'nombre_castellano' => 'valenciano',            'saludo' => 'Hola món',      'territorio' => 'Comunidad Valenciana'],
    'eu-biscayan'    => ['idioma' => 'Bizkaiera',              'nombre_castellano' => 'vizcaíno',              'saludo' => 'Kaixo mundua',  'territorio' => 'Bizkaia'],
    'oc-aranes'      => ['idioma' => 'Aranés',                 'nombre_castellano' => 'aranés',                'saludo' => 'Bon dia, mon',  'territorio' => 'Valle de Arán, Cataluña'],

    // Etiquetas privadas con -x-, en orden alfabético (23 idiomas)
    'an-x-ansotano'  => ['idioma' => 'Ansotano',               'nombre_castellano' => 'ansotano',              'saludo' => 'Ola mundo',     'territorio' => 'Valle de Ansó, Aragón'],
    'an-x-belsetan'  => ['idioma' => 'Belsetán',               'nombre_castellano' => 'belsetán',              'saludo' => 'Ola mundo',     'territorio' => 'Valle de Bielsa, Aragón'],
    'an-x-benasque'  => ['idioma' => 'Benasqués / Patués',     'nombre_castellano' => 'benasqués',             'saludo' => 'Ola mundo',     'territorio' => 'Valle de Benasque, Aragón'],
    'an-x-cheso'     => ['idioma' => 'Cheso',                  'nombre_castellano' => 'cheso',                 'saludo' => 'Ola mundo',     'territorio' => 'Valle de Hecho, Aragón'],
    'an-x-chistab'   => ['idioma' => 'Chistabín',              'nombre_castellano' => 'chistabín',             'saludo' => 'Ola mundo',     'territorio' => 'Valle de Gistaín, Aragón'],
    'an-x-ribagor'   => ['idioma' => 'Ribagorzano',            'nombre_castellano' => 'ribagorzano',           'saludo' => 'Ola mundo',     'territorio' => 'La Ribagorza, Aragón'],
    'an-x-tensino'   => ['idioma' => 'Tensino',                'nombre_castellano' => 'tensino',               'saludo' => 'Ola mundo',     'territorio' => 'Valle de Tena, Aragón'],
    'ast-x-eonavia'  => ['idioma' => 'Eonaviego',              'nombre_castellano' => 'eonaviego',             'saludo' => 'Ola mundo',     'territorio' => 'Occidente de Asturias'],
    'ast-x-lleones'  => ['idioma' => 'Llionés',                'nombre_castellano' => 'leonés',                'saludo' => 'Hola mundu',    'territorio' => 'León y áreas limítrofes'],
    'ast-x-montanes' => ['idioma' => 'Montañés',               'nombre_castellano' => 'montañés',              'saludo' => 'Hola mundu',    'territorio' => 'Cantabria'],
    'ca-x-balear'    => ['idioma' => 'Català balear',          'nombre_castellano' => 'catalán balear',        'saludo' => 'Hola món',      'territorio' => 'Islas Baleares'],
    'ca-x-central'   => ['idioma' => 'Català central',         'nombre_castellano' => 'catalán central',       'saludo' => 'Hola món',      'territorio' => 'Cataluña central'],
    'ca-x-nordocc'   => ['idioma' => 'Català nord-occidental', 'nombre_castellano' => 'catalán noroccidental', 'saludo' => 'Hola món',      'territorio' => 'Cataluña occidental y Franja de Aragón'],
    'es-x-andaluz'   => ['idioma' => 'Andaluz',                'nombre_castellano' => 'andaluz',               'saludo' => 'Hola mundo',    'territorio' => 'Andalucía'],
    'es-x-canario'   => ['idioma' => 'Español canario',        'nombre_castellano' => 'español de Canarias',   'saludo' => 'Hola mundo',    'territorio' => 'Islas Canarias'],
    'es-x-extrem'    => ['idioma' => 'Hablas extremeñas',      'nombre_castellano' => 'hablas extremeñas',     'saludo' => 'Hola mundo',    'territorio' => 'Extremadura'],
    'es-x-murciano'  => ['idioma' => 'Español murciano',       'nombre_castellano' => 'español murciano',      'saludo' => 'Hola mundo',    'territorio' => 'Región de Murcia'],
    'eu-x-gipuzkoa'  => ['idioma' => 'Gipuzkera',              'nombre_castellano' => 'guipuzcoano',           'saludo' => 'Kaixo mundua',  'territorio' => 'Gipuzkoa'],
    'eu-x-lapurdi'   => ['idioma' => 'Lapurtera',              'nombre_castellano' => 'labortano',             'saludo' => 'Kaixo mundua',   'territorio' => 'Labort, en Euskal Herria'],
    'eu-x-nafarra'   => ['idioma' => 'Nafarrera',              'nombre_castellano' => 'navarro',               'saludo' => 'Kaixo mundua',  'territorio' => 'Navarra'],
    'eu-x-zuberoa'   => ['idioma' => 'Zuberera',               'nombre_castellano' => 'suletino',              'saludo' => 'Kaixo mündüa',  'territorio' => 'Zuberoa, en Euskal Herria'],
    'gl-x-eonavia'   => ['idioma' => 'Galego-asturiano',       'nombre_castellano' => 'gallego-asturiano',     'saludo' => 'Ola mundo',     'territorio' => 'Occidente de Asturias'],
    'pt-x-olivenza'  => ['idioma' => 'Português oliventino',   'nombre_castellano' => 'portugués oliventino',  'saludo' => 'Olá mundo',     'territorio' => 'Olivenza, Extremadura'],
];
