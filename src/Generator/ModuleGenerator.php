<?php

declare(strict_types=1);

namespace Scaffold\Generator;

use Scaffold\Config\GeneratorConfig;

final class ModuleGenerator
{
    private string $templatesDir;
    private string $moduleDir;

    public function __construct(
        private readonly TemplateEngine $engine,
        private readonly FileGenerator  $fileGenerator,
    ) {
        $this->templatesDir = __DIR__ . '/../../templates';
    }

    public function generate(GeneratorConfig $config): void
    {
        $this->moduleDir = rtrim($config->outputPath, '/') . '/' . $config->moduleId;

        if (is_dir($this->moduleDir)) {
            throw new \RuntimeException(
                "Module directory already exists: {$this->moduleDir}\n" .
                "Delete it manually if you want to regenerate."
            );
        }

        echo PHP_EOL . "🚀 Generating module: {$config->moduleId}" . PHP_EOL;
        echo "📁 Target: {$this->moduleDir}" . PHP_EOL . PHP_EOL;

        $this->generateInstall($config);
        $this->generateLib();
        $this->generateAdmin();
        $this->generateRoot($config);
        $this->generateLang($config);

        echo PHP_EOL . "🎉 Module [{$config->moduleId}] generated successfully!" . PHP_EOL;
        echo "📦 Next: cd {$this->moduleDir} && composer install" . PHP_EOL . PHP_EOL;
    }

    private function generateInstall(GeneratorConfig $config): void
    {
        $this->renderTemplate('install/index.php.tpl',   'install/index.php');
        $this->renderTemplate('install/version.php.tpl', 'install/version.php');
    }

    private function generateLib(): void
    {
        $this->renderTemplate('lib/ServiceProvider.php.tpl', 'lib/ServiceProvider.php');
        $this->renderTemplate('lib/DI/Container.php.tpl',    'lib/DI/Container.php');
        $this->renderTemplate('lib/Config/YamlConfigLoader.php.tpl', 'lib/Config/YamlConfigLoader.php');
        $this->fileGenerator->write($this->path('lib/Config/config.yaml'), "# DI bindings\nservices:\n");
        $this->fileGenerator->writeEmpty($this->path('lib/DTO/.gitkeep'));
        $this->fileGenerator->writeEmpty($this->path('lib/Repository/.gitkeep'));
    }

    private function generateAdmin(): void
    {
        $this->renderTemplate('admin/menu.php.tpl', 'admin/menu.php');
    }

    private function generateRoot(GeneratorConfig $config): void
    {
        $this->renderTemplate('options.php.tpl',    'options.php');
        $this->renderTemplate('include.php.tpl',    'include.php');
        $this->renderTemplate('composer.json.tpl',  'composer.json');
    }

    private function generateLang(GeneratorConfig $config): void
    {
        $this->renderTemplate('lang/ru/install.php.tpl', 'lang/ru/install.php');
    }

    private function renderTemplate(string $tpl, string $target): void
    {
        $content = $this->engine->renderFile($this->templatesDir . '/' . $tpl);
        $this->fileGenerator->write($this->path($target), $content);
    }

    private function path(string $relative): string
    {
        return $this->moduleDir . '/' . $relative;
    }
}
