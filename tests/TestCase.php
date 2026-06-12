<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Tests;

use Oc\WorldCountries\Support\DataPathResolver;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function fixturePath(string $filename): string
    {
        return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . 'Fixtures' . DIRECTORY_SEPARATOR . $filename;
    }

    protected function fixtureDataPath(string $directory): DataPathResolver
    {
        return new DataPathResolver($directory);
    }

    protected function fixturesDirectory(): string
    {
        return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . 'Fixtures';
    }
}
