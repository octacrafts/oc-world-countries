<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Contracts;

use Oc\WorldCountries\DTOs\Country;

/**
 * Contract for accessing country data.
 */
interface CountryRepositoryInterface
{
    public function findByAlpha2(string $code): ?Country;

    public function findByAlpha3(string $code): ?Country;

    /**
     * @return list<Country>
     */
    public function all(): array;

    public function exists(string $code): bool;
}
