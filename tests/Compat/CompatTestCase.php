<?php

namespace Tests\McpCompat;

use Laravel\Mcp\Server\McpServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class CompatTestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            McpServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
    }
}
