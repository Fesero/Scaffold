<?php

declare(strict_types=1);

namespace Scaffold\Config;

final readonly class GeneratorConfig
{
    public string $moduleId;
    public string $classPrefix;
    public string $date;

    public function __construct(
        public string $vendor,
        public string $name,
        public string $description,
        public string $author,
        public string $outputPath,
    ) {
        $this->validate($vendor, 'vendor');
        $this->validate($name, 'name');

        $this->moduleId    = "$vendor.$name";
        $this->classPrefix = ucfirst($vendor) . ucfirst($name);
        $this->date        = date('Y-m-d');
    }

    private function validate(string $value, string $field): void
    {
        if (!preg_match('/^[a-z0-9_]+$/', $value)) {
            throw new \InvalidArgumentException(
                "Field '{$field}' must match [a-z0-9_], got: '{$value}'"
            );
        }

        if (\strlen($value) < 2 || strlen($value) > 30) {
            throw new \InvalidArgumentException(
                "Field '{$field}' length must be between 2 and 30 characters."
            );
        }
    }
}
