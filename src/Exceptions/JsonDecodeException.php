<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Exceptions;

use RuntimeException;

/**
 * Thrown when a JSON data file cannot be decoded.
 */
final class JsonDecodeException extends RuntimeException
{
    public function __construct(string $path, string $message)
    {
        parent::__construct(sprintf('Failed to decode JSON from %s: %s', $path, $message));
    }
}
