<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Tests\Support;

use Oc\WorldCountries\Exceptions\InvalidDataException;
use Oc\WorldCountries\Support\DataValidator;
use Oc\WorldCountries\Tests\TestCase;

final class DataValidatorTest extends TestCase
{
    private DataValidator $validator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->validator = new DataValidator();
    }

    public function test_it_validates_valid_country_record(): void
    {
        $this->validator->validateCountryRecord([
            'alpha_2' => 'PK',
            'alpha_3' => 'PAK',
            'name' => 'Pakistan',
            'numeric' => '586',
        ], 0);

        $this->addToAssertionCount(1);
    }

    public function test_it_rejects_country_record_with_missing_alpha_3(): void
    {
        $this->expectException(InvalidDataException::class);
        $this->expectExceptionMessage('Invalid country record at index 0: missing or empty field "alpha_3"');

        $this->validator->validateCountryRecord([
            'alpha_2' => 'PK',
            'name' => 'Pakistan',
            'numeric' => '586',
        ], 0);
    }

    public function test_it_rejects_country_record_with_invalid_flag_type(): void
    {
        $this->expectException(InvalidDataException::class);
        $this->expectExceptionMessage('Invalid country record at index 1: must be a string or null field "flag"');

        $this->validator->validateCountryRecord([
            'alpha_2' => 'PK',
            'alpha_3' => 'PAK',
            'name' => 'Pakistan',
            'numeric' => '586',
            'flag' => 123,
        ], 1);
    }

    public function test_it_validates_valid_region_record(): void
    {
        $this->validator->validateRegionRecord([
            'country_alpha_2' => 'PK',
            'country_alpha_3' => 'PAK',
            'code' => 'PB',
            'name' => 'Punjab',
            'type' => 'Province',
        ], 0);

        $this->addToAssertionCount(1);
    }

    public function test_it_rejects_region_record_with_empty_code(): void
    {
        $this->expectException(InvalidDataException::class);
        $this->expectExceptionMessage('Invalid region record at index 0: missing or empty field "code"');

        $this->validator->validateRegionRecord([
            'country_alpha_2' => 'PK',
            'country_alpha_3' => 'PAK',
            'code' => '',
            'name' => 'Punjab',
            'type' => 'Province',
        ], 0);
    }
}
