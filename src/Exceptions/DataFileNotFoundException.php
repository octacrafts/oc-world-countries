<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Exceptions;

use RuntimeException;

/**
 * Thrown when a required JSON data file cannot be found on disk.
 */
final class DataFileNotFoundException extends RuntimeException
{
    public function __construct(string $path)
    {
        parent::__construct(sprintf('Data file not found: %s', $path));
    }
}
