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

final class RequestLoggerService
{
    public static function log(int $statusCode): void
    {
        try {
            // Carpeta base de la parte privada del proyecto (dos niveles por encima de src/Services)
            $logsDir = dirname(__DIR__, 2) . '/logs';

            if (!is_dir($logsDir)) {
                mkdir($logsDir, 0755, true);
            }

            $filePath = $logsDir . '/' . date('Ym') . '.jsonl';

            $entry = [
                'timestamp' => date('c'),
                'metodo' => $_SERVER['REQUEST_METHOD'] ?? 'DESCONOCIDO',
                'uri' => $_SERVER['REQUEST_URI'] ?? '/',
                'estado' => $statusCode,
                'ip' => self::anonymizeIp(self::extractClientIp()),
                'agente' => $_SERVER['HTTP_USER_AGENT'] ?? 'desconocido',
            ];

            $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;

            file_put_contents($filePath, $line, FILE_APPEND | LOCK_EX);
        } catch (\Throwable) {
            // Si el loggin falla no se interrumpe la respuesta de la API
        }
    }

    private static function extractClientIp(): string
    {
        $forwarded = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
        if ($forwarded !== '') {
            $clientIp = trim(explode(',', $forwarded, 2)[0]);
            if (filter_var($clientIp, FILTER_VALIDATE_IP) !== false) {
                return $clientIp;
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    private static function anonymizeIp(string $ip): string
    {
        // IPv4: Anonimizamos el último byte (e.g., 83.45.120.14 -> 83.45.120.0)
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false) {
            $parts = explode('.', $ip);
            $parts[3] = '0';
            return implode('.', $parts);
        }

        // IPv6: Anonimizamos los ultimos 10 bytes
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false) {
            $packed = inet_pton($ip);
            if ($packed !== false) {
                $masked = substr($packed, 0, 6) . str_repeat("\0", 10);
                $result = inet_ntop($masked);
                if ($result !== false) {
                    return $result;
                }
            }
        }

        // Cualquier otro formato será una IP inválida
        return '0.0.0.0';
    }
}
