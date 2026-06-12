<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Contracts;

use Oc\WorldCountries\DTOs\Region;

/**
 * Contract for accessing region data.
 */
interface RegionRepositoryInterface
{
    public function find(string $countryCode, string $regionCode): ?Region;

    /**
     * @return list<Region>
     */
    public function all(): array;

    /**
     * @return list<Region>
     */
    public function forCountry(string $countryCode): array;

    public function exists(string $countryCode, string $regionCode): bool;
}
