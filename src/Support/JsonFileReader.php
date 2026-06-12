<?php

declare(strict_types=1);

namespace Oc\WorldCountries\Support;

use Oc\WorldCountries\Exceptions\DataFileNotFoundException;
use Oc\WorldCountries\Exceptions\JsonDecodeException;

/**
 * Reads and decodes JSON files with in-memory caching.
 */
final class JsonFileReader
{
    /** @var array<string, array<int, mixed>> */
    private array $cache = [];

    /**
     * @return array<int, mixed>
     */
    public function read(string $path): array
    {
        if (isset($this->cache[$path])) {
            return $this->cache[$path];
        }

        if (! is_file($path)) {
            throw new DataFileNotFoundException($path);
        }

        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new DataFileNotFoundException($path);
        }

        try {
            /** @var mixed $decoded */
            $decoded = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new JsonDecodeException($path, $exception->getMessage());
        }

        if (! is_array($decoded) || ! array_is_list($decoded)) {
            throw new JsonDecodeException($path, 'root element must be a JSON array');
        }

        $this->cache[$path] = $decoded;

        return $decoded;
    }
}
