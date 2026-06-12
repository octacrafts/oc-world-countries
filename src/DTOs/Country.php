<?php

declare(strict_types=1);

namespace Oc\WorldCountries\DTOs;

/**
 * Immutable country data object mapped from ISO 3166-1 records.
 */
final readonly class Country
{
    public function __construct(
        public string $alpha2,
        public string $alpha3,
        public string $name,
        public string $numeric,
        public ?string $flag,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            alpha2: $data['alpha_2'],
            alpha3: $data['alpha_3'],
            name: $data['name'],
            numeric: $data['numeric'],
            flag: $data['flag'] ?? null,
        );
    }
}
