<?php

declare(strict_types=1);

namespace Scaffold\Command;

use Scaffold\Config\GeneratorConfig;
use Scaffold\Generator\FileGenerator;
use Scaffold\Generator\ModuleGenerator;
use Scaffold\Generator\TemplateEngine;

final class GenerateModuleCommand
{
    public function execute(GeneratorConfig $config): void
    {
        $engine    = new TemplateEngine($config);
        $filegen   = new FileGenerator();
        $generator = new ModuleGenerator($engine, $filegen);

        $generator->generate($config);
    }
}
