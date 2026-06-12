<?php

declare(strict_types=1);

namespace Oc\WorldCountries\DTOs;

/**
 * Immutable region data object mapped from ISO 3166-2 records.
 */
final readonly class Region
{
    public function __construct(
        public string $countryAlpha2,
        public string $countryAlpha3,
        public string $code,
        public string $name,
        public string $type,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            countryAlpha2: $data['country_alpha_2'],
            countryAlpha3: $data['country_alpha_3'],
            code: $data['code'],
            name: $data['name'],
            type: $data['type'],
        );
    }
}
