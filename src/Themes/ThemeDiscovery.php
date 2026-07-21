<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Themes;

use FilesystemIterator;
use Generator;
use ReflectionClass;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeRegistry;

/**
 * Scans one or more directories for classes implementing ThemeContract and
 * registers them into a ThemeRegistry automatically, so a developer can
 * drop a new theme class into a configured folder rather than calling
 * ThemeManager::extend() by hand. Relies on the host application's own
 * autoloader to actually load each class (via class_exists()) rather than
 * requiring files directly, so it only ever discovers classes that follow
 * a real PSR-4 mapping.
 */
final class ThemeDiscovery
{
    public function __construct(
        private readonly ThemeRegistry $registry,
    ) {}

    /**
     * @param  array<int, string>  $paths
     * @return int Number of themes registered.
     */
    public function discover(array $paths, string $namespace): int
    {
        $registered = 0;

        foreach ($paths as $path) {
            if (! is_dir($path)) {
                continue;
            }

            foreach ($this->phpFilesIn($path) as $file) {
                $class = $this->classFromFile($file, $path, $namespace);

                if ($class !== null && $this->registerIfTheme($class)) {
                    $registered++;
                }
            }
        }

        return $registered;
    }

    /**
     * @return Generator<int, string>
     */
    private function phpFilesIn(string $path): Generator
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                yield $file->getPathname();
            }
        }
    }

    private function classFromFile(string $file, string $basePath, string $namespace): ?string
    {
        $realBase = realpath($basePath);
        $realFile = realpath($file);

        if ($realBase === false || $realFile === false) {
            return null;
        }

        $relative = ltrim(substr($realFile, strlen($realBase)), DIRECTORY_SEPARATOR);
        $relative = str_replace([DIRECTORY_SEPARATOR, '.php'], ['\\', ''], $relative);

        $class = rtrim($namespace, '\\') . '\\' . $relative;

        return class_exists($class) ? $class : null;
    }

    private function registerIfTheme(string $class): bool
    {
        $reflection = new ReflectionClass($class);

        if (! $reflection->implementsInterface(ThemeContract::class)) {
            return false;
        }

        if (! $reflection->isInstantiable()) {
            return false;
        }

        $constructor = $reflection->getConstructor();

        if ($constructor !== null && $constructor->getNumberOfRequiredParameters() > 0) {
            // Discoverable themes must be constructible with no arguments;
            // anything else has to be registered manually via extend().
            return false;
        }

        /** @var ThemeContract $instance */
        $instance = $reflection->newInstance();

        $this->registry->register($instance->key(), static fn (): ThemeContract => $instance);

        return true;
    }
}
