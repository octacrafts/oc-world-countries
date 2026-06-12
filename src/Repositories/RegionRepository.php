<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Repositories;

use Oc\WorldCountries\Contracts\CountryRepositoryInterface;
use Oc\WorldCountries\Contracts\RegionRepositoryInterface;
use Oc\WorldCountries\DTOs\Region;
use Oc\WorldCountries\Exceptions\InvalidDataException;
use Oc\WorldCountries\Support\DataPathResolver;
use Oc\WorldCountries\Support\DataValidator;
use Oc\WorldCountries\Support\JsonFileReader;

/**
 * Loads, validates, and caches region data from JSON.
 */
final class RegionRepository implements RegionRepositoryInterface
{
    /** @var list<Region>|null */
    private ?array $allRegions = null;

    /** @var array<string, array<string, Region>>|null */
    private ?array $indexedByCountry = null;

    public function __construct(
        private readonly CountryRepositoryInterface $countryRepository,
        private readonly JsonFileReader $jsonFileReader = new JsonFileReader(),
        private readonly DataPathResolver $dataPathResolver = new DataPathResolver(),
        private readonly DataValidator $dataValidator = new DataValidator(),
    ) {
    }

    public function find(string $countryCode, string $regionCode): ?Region
    {
        $this->load();

        $countryAlpha2 = $this->resolveCountryAlpha2($countryCode);

        if ($countryAlpha2 === null) {
            return null;
        }

        return $this->indexedByCountry[$countryAlpha2][strtoupper($regionCode)] ?? null;
    }

    /**
     * @return list<Region>
     */
    public function all(): array
    {
        $this->load();

        return $this->allRegions ?? [];
    }

    /**
     * @return list<Region>
     */
    public function forCountry(string $countryCode): array
    {
        $this->load();

        $countryAlpha2 = $this->resolveCountryAlpha2($countryCode);

        if ($countryAlpha2 === null) {
            return [];
        }

        return array_values($this->indexedByCountry[$countryAlpha2] ?? []);
    }

    public function exists(string $countryCode, string $regionCode): bool
    {
        return $this->find($countryCode, $regionCode) !== null;
    }

    private function load(): void
    {
        if ($this->allRegions !== null) {
            return;
        }

        $records = $this->jsonFileReader->read($this->dataPathResolver->regionsFile());

        $allRegions = [];
        $indexedByCountry = [];

        foreach ($records as $index => $record) {
            if (! is_array($record)) {
                throw new InvalidDataException('region', (int) $index, 'record', 'must be an object');
            }

            $this->dataValidator->validateRegionRecord($record, (int) $index);

            $region = Region::fromArray($record);
            $allRegions[] = $region;
            $indexedByCountry[$region->countryAlpha2][$region->code] = $region;
        }

        $this->allRegions = $allRegions;
        $this->indexedByCountry = $indexedByCountry;
    }

    private function resolveCountryAlpha2(string $countryCode): ?string
    {
        $normalizedCode = strtoupper($countryCode);

        if (strlen($normalizedCode) === 2) {
            return $this->countryRepository->findByAlpha2($normalizedCode)?->alpha2;
        }

        if (strlen($normalizedCode) === 3) {
            return $this->countryRepository->findByAlpha3($normalizedCode)?->alpha2;
        }

        return null;
    }
}
