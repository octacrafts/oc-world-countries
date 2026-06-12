<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Tests\Repositories;

use Oc\WorldCountries\Exceptions\InvalidDataException;
use Oc\WorldCountries\Repositories\CountryRepository;
use Oc\WorldCountries\Repositories\RegionRepository;
use Oc\WorldCountries\Support\DataPathResolver;
use Oc\WorldCountries\Support\JsonFileReader;
use Oc\WorldCountries\Tests\TestCase;

final class RegionRepositoryTest extends TestCase
{
    public function test_it_finds_region_by_country_and_code(): void
    {
        $repository = $this->makeRepository();

        $region = $repository->find('pk', 'pb');

        $this->assertNotNull($region);
        $this->assertSame('Punjab', $region->name);
    }

    public function test_it_finds_regions_for_country_by_alpha3(): void
    {
        $repository = $this->makeRepository();

        $regions = $repository->forCountry('pak');

        $this->assertCount(2, $regions);
    }

    public function test_it_returns_empty_array_for_unknown_country(): void
    {
        $repository = $this->makeRepository();

        $this->assertSame([], $repository->forCountry('ZZ'));
    }

    public function test_it_checks_region_existence(): void
    {
        $repository = $this->makeRepository();

        $this->assertTrue($repository->exists('PK', 'PB'));
        $this->assertFalse($repository->exists('PK', 'XX'));
    }

    public function test_it_returns_all_regions(): void
    {
        $repository = $this->makeRepository();

        $this->assertCount(3, $repository->all());
    }

    public function test_it_loads_real_dataset(): void
    {
        $countryRepository = new CountryRepository();
        $repository = new RegionRepository($countryRepository);

        $this->assertGreaterThan(1000, count($repository->all()));
        $this->assertSame('Punjab', $repository->find('PK', 'PB')?->name);
    }

    public function test_it_throws_for_invalid_region_dataset(): void
    {
        $fixtures = $this->fixturesDirectory();

        copy($fixtures . DIRECTORY_SEPARATOR . 'valid_countries.json', $fixtures . DIRECTORY_SEPARATOR . 'countries.json');
        copy($fixtures . DIRECTORY_SEPARATOR . 'invalid_region_empty_code.json', $fixtures . DIRECTORY_SEPARATOR . 'regions.json');

        $countryRepository = new CountryRepository(
            dataPathResolver: new DataPathResolver($fixtures),
        );

        $repository = new RegionRepository(
            countryRepository: $countryRepository,
            dataPathResolver: new DataPathResolver($fixtures),
        );

        $this->expectException(InvalidDataException::class);

        $repository->all();
    }

    private function makeRepository(): RegionRepository
    {
        $fixtures = $this->fixturesDirectory();

        copy($fixtures . DIRECTORY_SEPARATOR . 'valid_countries.json', $fixtures . DIRECTORY_SEPARATOR . 'countries.json');
        copy($fixtures . DIRECTORY_SEPARATOR . 'valid_regions.json', $fixtures . DIRECTORY_SEPARATOR . 'regions.json');

        $countryRepository = new CountryRepository(
            dataPathResolver: new DataPathResolver($fixtures),
        );

        return new RegionRepository(
            countryRepository: $countryRepository,
            dataPathResolver: new DataPathResolver($fixtures),
        );
    }

    protected function tearDown(): void
    {
        $fixtures = $this->fixturesDirectory();

        foreach (['countries.json', 'regions.json'] as $filename) {
            $path = $fixtures . DIRECTORY_SEPARATOR . $filename;

            if (is_file($path)) {
                unlink($path);
            }
        }

        parent::tearDown();
    }
}
