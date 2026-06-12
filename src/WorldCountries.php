<?php

declare(strict_types=1);

namespace Oc\WorldCountries;

use Oc\WorldCountries\Contracts\CountryRepositoryInterface;
use Oc\WorldCountries\Contracts\RegionRepositoryInterface;
use Oc\WorldCountries\DTOs\Country;
use Oc\WorldCountries\DTOs\Region;
use Oc\WorldCountries\Repositories\CountryRepository;
use Oc\WorldCountries\Repositories\RegionRepository;

/**
 * Framework-agnostic entry point for world countries and regions.
 */
final class WorldCountries
{
    private readonly CountryRepositoryInterface $countryRepository;

    private readonly RegionRepositoryInterface $regionRepository;

    public function __construct(
        ?CountryRepositoryInterface $countryRepository = null,
        ?RegionRepositoryInterface $regionRepository = null,
    ) {
        $this->countryRepository = $countryRepository ?? new CountryRepository();
        $this->regionRepository = $regionRepository ?? new RegionRepository(
            countryRepository: $this->countryRepository,
        );
    }

    /**
     * @return list<Country>
     */
    public function countries(): array
    {
        return $this->countryRepository->all();
    }

    public function country(string $alpha2): ?Country
    {
        return $this->countryRepository->findByAlpha2(strtoupper($alpha2));
    }

    public function countryByAlpha3(string $alpha3): ?Country
    {
        return $this->countryRepository->findByAlpha3(strtoupper($alpha3));
    }

    public function hasCountry(string $code): bool
    {
        return $this->countryRepository->exists($code);
    }

    /**
     * @return list<Region>
     */
    public function regions(string $countryCode): array
    {
        return $this->regionRepository->forCountry($countryCode);
    }

    public function region(string $countryCode, string $regionCode): ?Region
    {
        return $this->regionRepository->find($countryCode, $regionCode);
    }

    public function hasRegion(string $countryCode, string $regionCode): bool
    {
        return $this->regionRepository->exists($countryCode, $regionCode);
    }

    /**
     * @return list<Country>
     */
    public function searchCountries(string $query): array
    {
        $normalizedQuery = mb_strtolower($query);

        return array_values(array_filter(
            $this->countryRepository->all(),
            static fn (Country $country): bool => self::matchesQuery($normalizedQuery, [
                $country->name,
                $country->alpha2,
                $country->alpha3,
            ]),
        ));
    }

    /**
     * @return list<Region>
     */
    public function searchRegions(string $countryCode, string $query): array
    {
        $normalizedQuery = mb_strtolower($query);

        return array_values(array_filter(
            $this->regionRepository->forCountry($countryCode),
            static fn (Region $region): bool => self::matchesQuery($normalizedQuery, [
                $region->name,
                $region->code,
            ]),
        ));
    }

    /**
     * @return array<string, string>
     */
    public function countryOptions(): array
    {
        $options = [];

        foreach ($this->countryRepository->all() as $country) {
            $options[$country->alpha2] = $country->name;
        }

        return $options;
    }

    /**
     * @return array<string, string>
     */
    public function regionOptions(string $countryCode): array
    {
        $options = [];

        foreach ($this->regionRepository->forCountry($countryCode) as $region) {
            $options[$region->code] = $region->name;
        }

        return $options;
    }

    /**
     * @param list<string> $fields
     */
    private static function matchesQuery(string $query, array $fields): bool
    {
        foreach ($fields as $field) {
            if (mb_stripos($field, $query) !== false) {
                return true;
            }
        }

        return false;
    }
}
