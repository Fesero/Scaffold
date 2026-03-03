<?php

declare(strict_types=1);

namespace Scaffold\Generator;

use Scaffold\Config\GeneratorConfig;

final class TemplateEngine
{
    private array $vars;

    public function __construct(GeneratorConfig $config)
    {
        $this->vars = [
            '{{VENDOR}}'      => $config->vendor,
            '{{NAME}}'        => $config->name,
            '{{MODULE_ID}}'   => $config->moduleId,
            '{{CLASS_PREFIX}}' => $config->classPrefix,
            '{{DESCRIPTION}}' => $config->description,
            '{{AUTHOR}}'      => $config->author,
            '{{DATE}}'        => $config->date,
            '{{YEAR}}'        => date('Y'),
            '{{VENDOR_UPPER}}' => strtoupper($config->vendor),
            '{{NAME_UPPER}}'  => strtoupper($config->name),
        ];
    }

    public function render(string $template): string
    {
        return str_replace(
            array_keys($this->vars),
            array_values($this->vars),
            $template
        );
    }

    public function renderFile(string $templatePath): string
    {
        if (!file_exists($templatePath)) {
            throw new \RuntimeException("Template not found: {$templatePath}");
        }
        return $this->render(file_get_contents($templatePath));
    }
}
