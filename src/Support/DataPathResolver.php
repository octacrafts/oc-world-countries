<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Support;

/**
 * Resolves paths to bundled JSON data files.
 */
final class DataPathResolver
{
    public function __construct(
        private readonly ?string $basePath = null,
    ) {
    }

    public function basePath(): string
    {
        return $this->basePath ?? dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'data';
    }

    public function countriesFile(): string
    {
        return $this->basePath() . DIRECTORY_SEPARATOR . 'countries.json';
    }

    public function regionsFile(): string
    {
        return $this->basePath() . DIRECTORY_SEPARATOR . 'regions.json';
    }
}
