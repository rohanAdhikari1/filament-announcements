<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

/**
 * The public entry point for resolving themes. Unlike the Driver system
 * (which splits instantiation/caching into a separate DriverResolver),
 * theme resolution has no per-key validation concerns beyond the contract
 * check, so that responsibility is folded directly into this class —
 * ThemeRenderer covers the genuinely distinct concern (turning a resolved
 * theme into presentation-ready output).
 */
final class ThemeManager
{
    /**
     * @var array<string, ThemeContract>
     */
    private array $resolved = [];

    public function __construct(
        private readonly Container $container,
        private readonly ThemeRegistry $registry,
        private readonly ConfigRepository $config,
    ) {}

    public function theme(Theme|string|null $name = null): ThemeContract
    {
        $key = $this->normalizeKey($name ?? $this->getDefaultTheme());

        if (isset($this->resolved[$key])) {
            return $this->resolved[$key];
        }

        $factory = $this->registry->resolver($key);
        $theme = $factory($this->container);

        if (! $theme instanceof ThemeContract) {
            throw new InvalidArgumentException(sprintf(
                'Theme [%s] must resolve to an instance of %s, [%s] given.',
                $key,
                ThemeContract::class,
                get_debug_type($theme),
            ));
        }

        return $this->resolved[$key] = $theme;
    }

    /**
     * @param  Closure(mixed): ThemeContract  $resolver
     */
    public function extend(Theme|string $name, Closure $resolver): static
    {
        $key = $this->normalizeKey($name);
        $this->registry->register($key, $resolver);
        unset($this->resolved[$key]);

        return $this;
    }

    public function has(Theme|string $name): bool
    {
        return $this->registry->has($this->normalizeKey($name));
    }

    public function getDefaultTheme(): string
    {
        return $this->config->get('filament-announcements.defaults.theme', Theme::Default->value);
    }

    /**
     * @return array<int, string>
     */
    public function availableThemes(): array
    {
        return $this->registry->keys();
    }

    private function normalizeKey(Theme|string $name): string
    {
        return $name instanceof Theme ? $name->value : $name;
    }
}
