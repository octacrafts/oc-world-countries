<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Repositories;

use Oc\WorldCountries\Contracts\CountryRepositoryInterface;
use Oc\WorldCountries\DTOs\Country;
use Oc\WorldCountries\Exceptions\InvalidDataException;
use Oc\WorldCountries\Support\DataPathResolver;
use Oc\WorldCountries\Support\DataValidator;
use Oc\WorldCountries\Support\JsonFileReader;

/**
 * Loads, validates, and caches country data from JSON.
 */
final class CountryRepository implements CountryRepositoryInterface
{
    /** @var array<string, Country>|null */
    private ?array $indexedByAlpha2 = null;

    /** @var array<string, Country>|null */
    private ?array $indexedByAlpha3 = null;

    public function __construct(
        private readonly JsonFileReader $jsonFileReader = new JsonFileReader(),
        private readonly DataPathResolver $dataPathResolver = new DataPathResolver(),
        private readonly DataValidator $dataValidator = new DataValidator(),
    ) {
    }

    public function findByAlpha2(string $code): ?Country
    {
        $this->load();

        return $this->indexedByAlpha2[strtoupper($code)] ?? null;
    }

    public function findByAlpha3(string $code): ?Country
    {
        $this->load();

        return $this->indexedByAlpha3[strtoupper($code)] ?? null;
    }

    /**
     * @return list<Country>
     */
    public function all(): array
    {
        $this->load();

        return array_values($this->indexedByAlpha2 ?? []);
    }

    public function exists(string $code): bool
    {
        $normalizedCode = strtoupper($code);

        return $this->findByAlpha2($normalizedCode) !== null
            || $this->findByAlpha3($normalizedCode) !== null;
    }

    private function load(): void
    {
        if ($this->indexedByAlpha2 !== null) {
            return;
        }

        $records = $this->jsonFileReader->read($this->dataPathResolver->countriesFile());

        $indexedByAlpha2 = [];
        $indexedByAlpha3 = [];

        foreach ($records as $index => $record) {
            if (! is_array($record)) {
                throw new InvalidDataException('country', (int) $index, 'record', 'must be an object');
            }

            $this->dataValidator->validateCountryRecord($record, (int) $index);

            $country = Country::fromArray($record);
            $indexedByAlpha2[$country->alpha2] = $country;
            $indexedByAlpha3[$country->alpha3] = $country;
        }

        $this->indexedByAlpha2 = $indexedByAlpha2;
        $this->indexedByAlpha3 = $indexedByAlpha3;
    }
}
