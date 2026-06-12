<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Support;

use Oc\WorldCountries\Exceptions\InvalidDataException;

/**
 * Validates raw JSON records before mapping to DTOs.
 */
final class DataValidator
{
    /**
     * @param array<string, mixed> $record
     */
    public function validateCountryRecord(array $record, int $index): void
    {
        $this->validateRequiredStringFields($record, $index, 'country', [
            'alpha_2',
            'alpha_3',
            'name',
            'numeric',
        ]);

        if (array_key_exists('flag', $record) && $record['flag'] !== null && ! is_string($record['flag'])) {
            throw new InvalidDataException('country', $index, 'flag', 'must be a string or null');
        }
    }

    /**
     * @param array<string, mixed> $record
     */
    public function validateRegionRecord(array $record, int $index): void
    {
        $this->validateRequiredStringFields($record, $index, 'region', [
            'country_alpha_2',
            'country_alpha_3',
            'code',
            'name',
            'type',
        ]);
    }

    /**
     * @param array<string, mixed> $record
     * @param list<string> $fields
     */
    private function validateRequiredStringFields(
        array $record,
        int $index,
        string $entity,
        array $fields,
    ): void {
        foreach ($fields as $field) {
            if (! isset($record[$field]) || ! is_string($record[$field]) || $record[$field] === '') {
                throw new InvalidDataException($entity, $index, $field);
            }
        }
    }
}
