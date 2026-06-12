<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Exceptions;

use RuntimeException;

/**
 * Thrown when a record in a JSON dataset fails validation.
 */
final class InvalidDataException extends RuntimeException
{
    public function __construct(string $entity, int $index, string $field, string $reason = 'missing or empty')
    {
        parent::__construct(sprintf(
            'Invalid %s record at index %d: %s field "%s"',
            $entity,
            $index,
            $reason,
            $field,
        ));
    }
}
