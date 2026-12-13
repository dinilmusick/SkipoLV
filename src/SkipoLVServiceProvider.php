<?php

declare(strict_types=1);

namespace SkipoLV;

use FloksLV\ComponentRegistry;
use Illuminate\Support\ServiceProvider;
use KloksLV\CapabilityRegistry;

final class SkipoLVServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            ApplicationComposer::class,
            static fn ($app): ApplicationComposer => new ApplicationComposer(
                $app->make(CapabilityRegistry::class),
                $app->make(ComponentRegistry::class)
            )
        );
    }

    public function boot(): void
    {
    }
}
