<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Tests\DTOs;

use Oc\WorldCountries\DTOs\Country;
use Oc\WorldCountries\Tests\TestCase;

final class CountryTest extends TestCase
{
    public function test_it_maps_array_to_country_dto(): void
    {
        $country = Country::fromArray([
            'alpha_2' => 'PK',
            'alpha_3' => 'PAK',
            'flag' => '🇵🇰',
            'name' => 'Pakistan',
            'numeric' => '586',
        ]);

        $this->assertSame('PK', $country->alpha2);
        $this->assertSame('PAK', $country->alpha3);
        $this->assertSame('Pakistan', $country->name);
        $this->assertSame('586', $country->numeric);
        $this->assertSame('🇵🇰', $country->flag);
    }

    public function test_it_allows_null_flag(): void
    {
        $country = Country::fromArray([
            'alpha_2' => 'PK',
            'alpha_3' => 'PAK',
            'name' => 'Pakistan',
            'numeric' => '586',
        ]);

        $this->assertNull($country->flag);
    }
}
