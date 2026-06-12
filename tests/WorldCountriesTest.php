<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Tests;

use Oc\WorldCountries\WorldCountries;

final class WorldCountriesTest extends TestCase
{
    private WorldCountries $world;

    protected function setUp(): void
    {
        parent::setUp();

        $this->world = new WorldCountries();
    }

    public function test_it_finds_country_by_alpha2(): void
    {
        $pakistan = $this->world->country('PK');

        $this->assertNotNull($pakistan);
        $this->assertSame('Pakistan', $pakistan->name);
        $this->assertSame('PAK', $pakistan->alpha3);
    }

    public function test_it_finds_country_by_alpha3(): void
    {
        $pakistan = $this->world->countryByAlpha3('PAK');

        $this->assertNotNull($pakistan);
        $this->assertSame('PK', $pakistan->alpha2);
    }

    public function test_it_checks_country_existence(): void
    {
        $this->assertTrue($this->world->hasCountry('PK'));
        $this->assertTrue($this->world->hasCountry('pak'));
        $this->assertFalse($this->world->hasCountry('ZZ'));
    }

    public function test_it_returns_regions_for_country(): void
    {
        $regions = $this->world->regions('PK');

        $this->assertNotEmpty($regions);
        $this->assertContainsOnlyInstancesOf(\Oc\WorldCountries\DTOs\Region::class, $regions);
    }

    public function test_it_finds_region_by_country_and_code(): void
    {
        $punjab = $this->world->region('PK', 'PB');

        $this->assertNotNull($punjab);
        $this->assertSame('Punjab', $punjab->name);
        $this->assertSame('Province', $punjab->type);
    }

    public function test_it_checks_region_existence(): void
    {
        $this->assertTrue($this->world->hasRegion('PK', 'PB'));
        $this->assertFalse($this->world->hasRegion('PK', 'XX'));
    }

    public function test_it_searches_countries_case_insensitively(): void
    {
        $results = $this->world->searchCountries('pak');

        $this->assertNotEmpty($results);
        $this->assertSame('Pakistan', $results[0]->name);
    }

    public function test_it_searches_regions_case_insensitively(): void
    {
        $results = $this->world->searchRegions('PK', 'pun');

        $this->assertNotEmpty($results);
        $this->assertSame('Punjab', $results[0]->name);
    }

    public function test_it_builds_country_options(): void
    {
        $options = $this->world->countryOptions();

        $this->assertArrayHasKey('PK', $options);
        $this->assertSame('Pakistan', $options['PK']);
    }

    public function test_it_builds_region_options(): void
    {
        $options = $this->world->regionOptions('PK');

        $this->assertArrayHasKey('PB', $options);
        $this->assertSame('Punjab', $options['PB']);
    }

    public function test_it_returns_all_countries(): void
    {
        $countries = $this->world->countries();

        $this->assertGreaterThan(200, count($countries));
        $this->assertContainsOnlyInstancesOf(\Oc\WorldCountries\DTOs\Country::class, $countries);
    }
}
