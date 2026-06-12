<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Tests\Support;

use Oc\WorldCountries\Exceptions\DataFileNotFoundException;
use Oc\WorldCountries\Exceptions\JsonDecodeException;
use Oc\WorldCountries\Support\JsonFileReader;
use Oc\WorldCountries\Tests\TestCase;

final class JsonFileReaderTest extends TestCase
{
    public function test_it_reads_and_caches_json_file(): void
    {
        $reader = new JsonFileReader();
        $path = $this->fixturePath('valid_countries.json');

        $first = $reader->read($path);
        $second = $reader->read($path);

        $this->assertSame($first, $second);
        $this->assertCount(2, $first);
    }

    public function test_it_throws_when_file_is_missing(): void
    {
        $reader = new JsonFileReader();

        $this->expectException(DataFileNotFoundException::class);
        $this->expectExceptionMessage('Data file not found:');

        $reader->read($this->fixturePath('does-not-exist.json'));
    }

    public function test_it_throws_when_json_is_malformed(): void
    {
        $reader = new JsonFileReader();

        $this->expectException(JsonDecodeException::class);
        $this->expectExceptionMessage('Failed to decode JSON from');

        $reader->read($this->fixturePath('malformed.json'));
    }

    public function test_it_throws_when_root_is_not_an_array(): void
    {
        $reader = new JsonFileReader();

        $this->expectException(JsonDecodeException::class);
        $this->expectExceptionMessage('root element must be a JSON array');

        $reader->read($this->fixturePath('non_array_root.json'));
    }
}
