#!/usr/bin/env php
<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Scaffold\Command\GenerateModuleCommand;
use Scaffold\Config\GeneratorConfig;

$options = getopt('', [
    'vendor:',
    'name:',
    'description::',
    'author::',
    'output::',
]);

$missing = array_diff(['vendor', 'name'], array_keys($options));
if (!empty($missing)) {
    echo "❌ Missing required options: --" . implode(', --', $missing) . PHP_EOL;
    echo "Usage: php scaffold.php --vendor=myvendor --name=mymodule [--description=\"...\"] [--author=\"...\"] [--output=/path]" . PHP_EOL;
    exit(1);
}

try {
    $config = new GeneratorConfig(
        vendor: $options['vendor'],
        name: $options['name'],
        description: $options['description'] ?? '',
        author: $options['author'] ?? 'Developer',
        outputPath: $options['output'] ?? getcwd() . '/local/modules',
    );

    $command = new GenerateModuleCommand();
    $command->execute($config);

} catch (\InvalidArgumentException $e) {
    echo "❌ Validation error: " . $e->getMessage() . PHP_EOL;
    exit(1);
} catch (\RuntimeException $e) {
    echo "❌ Runtime error: " . $e->getMessage() . PHP_EOL;
    exit(1);
}
