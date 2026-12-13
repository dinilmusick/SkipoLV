<?php

declare(strict_types=1);

namespace SkipoLV;

use FloksLV\ComponentRegistry;
use KloksLV\CapabilityRegistry;

final class ApplicationComposer
{
    public function __construct(
        private readonly CapabilityRegistry $capabilities,
        private readonly ComponentRegistry $components
    ) {
    }

    /** @return array{capabilities: list<string>, components: list<string>} */
    public function manifest(): array
    {
        return [
            'capabilities' => $this->capabilities->capabilities(),
            'components' => $this->components->list(),
        ];
    }
}
