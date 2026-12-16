<?php

declare(strict_types=1);

namespace SkipoLV;

use FloksLV\FloksRuntime;
use GutLV\GutStrings;

class SkipoApp
{
    private string $id;
    private string $name;
    private FloksRuntime $floks;
    /** @var array<int, string> */
    private array $layers = ['GutLV', 'KrnlLV', 'FrnlLV', 'KloksLV', 'FloksLV', 'SkipoLV'];
    /** @var array<string, array<string, mixed>> */
    private array $providers = [];
    /** @var array<string, callable> */
    private array $tools = [];
    /** @var array<int, string> */
    private array $traces = [];

    public function __construct(string $id, string $name, ?FloksRuntime $floks = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->floks = $floks ?? new FloksRuntime();
    }

    public function floks(): FloksRuntime { return $this->floks; }

    public function isValid(): bool
    {
        return !GutStrings::isBlank($this->id) && !GutStrings::isBlank($this->name);
    }

    public function registerProvider(string $name, string $kind, array $config = []): void
    {
        $this->providers[$name] = compact('name', 'kind', 'config');
    }

    public function getProvider(string $name): ?array
    {
        return $this->providers[$name] ?? null;
    }

    public function registerTool(string $name, callable $fn): void
    {
        $this->tools[$name] = $fn;
    }

    public function runTask(string $toolName, mixed ...$args): mixed
    {
        $this->traces[] = "call:{$toolName}";
        return ($this->tools[$toolName])(...$args);
    }

    /** @return array<int, string> */
    public function traces(): array { return $this->traces; }

    /** @return array<string, mixed> */
    public function status(): array
    {
        return [
            'app' => $this->name,
            'valid' => $this->isValid(),
            'layers' => count($this->layers),
            'panels' => count($this->floks->renderSummary()),
        ];
    }
}
