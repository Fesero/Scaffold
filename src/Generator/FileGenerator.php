<?php

declare(strict_types=1);

namespace Scaffold\Generator;

final class FileGenerator
{
    public function write(string $targetPath, string $content): void
    {
        $dir = dirname($targetPath);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!is_writable($dir)) {
            throw new \RuntimeException("Directory is not writable: {$dir}");
        }

        file_put_contents($targetPath, $content);
        echo "  ✅ Created: " . $targetPath . PHP_EOL;
    }

    public function writeEmpty(string $targetPath): void
    {
        $this->write($targetPath, '');
    }
}
