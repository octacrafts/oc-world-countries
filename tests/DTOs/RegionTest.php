<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Tests\DTOs;

use Oc\WorldCountries\DTOs\Region;
use Oc\WorldCountries\Tests\TestCase;

final class RegionTest extends TestCase
{
    public function test_it_maps_array_to_region_dto(): void
    {
        $region = Region::fromArray([
            'country_alpha_2' => 'PK',
            'country_alpha_3' => 'PAK',
            'code' => 'PB',
            'name' => 'Punjab',
            'type' => 'Province',
        ]);

        $this->assertSame('PK', $region->countryAlpha2);
        $this->assertSame('PAK', $region->countryAlpha3);
        $this->assertSame('PB', $region->code);
        $this->assertSame('Punjab', $region->name);
        $this->assertSame('Province', $region->type);
    }
}
