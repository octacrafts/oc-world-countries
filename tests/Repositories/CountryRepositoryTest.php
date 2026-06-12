<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Tests\Repositories;

use Oc\WorldCountries\Exceptions\InvalidDataException;
use Oc\WorldCountries\Repositories\CountryRepository;
use Oc\WorldCountries\Support\DataPathResolver;
use Oc\WorldCountries\Support\JsonFileReader;
use Oc\WorldCountries\Tests\TestCase;

final class CountryRepositoryTest extends TestCase
{
    public function test_it_finds_country_by_alpha2(): void
    {
        $repository = $this->makeRepository();

        $country = $repository->findByAlpha2('pk');

        $this->assertNotNull($country);
        $this->assertSame('PK', $country->alpha2);
        $this->assertSame('Pakistan', $country->name);
    }

    public function test_it_finds_country_by_alpha3(): void
    {
        $repository = $this->makeRepository();

        $country = $repository->findByAlpha3('pak');

        $this->assertNotNull($country);
        $this->assertSame('PAK', $country->alpha3);
    }

    public function test_it_returns_null_for_unknown_country(): void
    {
        $repository = $this->makeRepository();

        $this->assertNull($repository->findByAlpha2('ZZ'));
    }

    public function test_it_checks_country_existence_by_alpha2_or_alpha3(): void
    {
        $repository = $this->makeRepository();

        $this->assertTrue($repository->exists('pk'));
        $this->assertTrue($repository->exists('pak'));
        $this->assertFalse($repository->exists('zz'));
    }

    public function test_it_returns_all_countries(): void
    {
        $repository = $this->makeRepository();

        $this->assertCount(2, $repository->all());
    }

    public function test_it_loads_real_dataset(): void
    {
        $repository = new CountryRepository();

        $this->assertGreaterThan(200, count($repository->all()));
        $this->assertSame('Pakistan', $repository->findByAlpha2('PK')?->name);
    }

    public function test_it_throws_for_invalid_country_dataset(): void
    {
        $fixtures = $this->fixturesDirectory();

        copy(
            $fixtures . DIRECTORY_SEPARATOR . 'invalid_country_missing_field.json',
            $fixtures . DIRECTORY_SEPARATOR . 'countries.json',
        );

        $repository = new CountryRepository(
            dataPathResolver: new DataPathResolver($fixtures),
            jsonFileReader: new JsonFileReader(),
        );

        $this->expectException(InvalidDataException::class);

        $repository->all();
    }

    private function makeRepository(): CountryRepository
    {
        $fixtures = $this->fixturesDirectory();

        copy($fixtures . DIRECTORY_SEPARATOR . 'valid_countries.json', $fixtures . DIRECTORY_SEPARATOR . 'countries.json');

        return new CountryRepository(
            dataPathResolver: new DataPathResolver($fixtures),
        );
    }

    protected function tearDown(): void
    {
        $countriesFixture = $this->fixturesDirectory() . DIRECTORY_SEPARATOR . 'countries.json';

        if (is_file($countriesFixture)) {
            unlink($countriesFixture);
        }

        parent::tearDown();
    }
}
