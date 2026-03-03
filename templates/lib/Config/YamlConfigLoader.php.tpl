<?php

declare(strict_types=1);

namespace {{CLASS_PREFIX}}\Config;

final class YamlConfigLoader
{
    public static function load(string $path): array
    {
        if (!file_exists($path)) {
            throw new \RuntimeException("Config file not found: {$path}");
        }

        // Используем встроенный парсер если yaml extension доступен
        if (function_exists('yaml_parse_file')) {
            return yaml_parse_file($path) ?? [];
        }

        // Fallback: минимальный inline-парсер key: value
        $result = [];
        foreach (file($path) as $line) {
            $line = trim($line);
            if (str_starts_with($line, '#') || !str_contains($line, ':')) {
                continue;
            }
            [$key, $val] = explode(':', $line, 2);
            $result[trim($key)] = trim($val);
        }

        return $result;
    }
}
