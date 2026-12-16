<?php

declare(strict_types=1);

namespace SkipoLV\Tests;

use PHPUnit\Framework\TestCase;
use SkipoLV\SkipoApp;

final class SkipoLVTest extends TestCase
{
    public function testSkipoParity(): void
    {
        $app = new SkipoApp('app1', 'Kone');
        $app->registerProvider('supabase', 'db', ['region' => 'us-east-1']);
        $this->assertSame('db', $app->getProvider('supabase')['kind']);
        $app->floks()->mountPanel('main', 'Dashboard');
        $app->registerTool('echo', static fn(string $x): string => "echo:{$x}");
        $this->assertSame('echo:ok', $app->runTask('echo', 'ok'));
        $this->assertSame(['call:echo'], $app->traces());
        $this->assertSame(['app' => 'Kone', 'valid' => true, 'layers' => 6, 'panels' => 1], $app->status());
    }
}
