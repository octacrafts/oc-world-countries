<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$dataDir = $root . DIRECTORY_SEPARATOR . 'data';

if (! is_dir($dataDir)) {
    mkdir($dataDir, 0777, true);
}

$raw = json_decode(file_get_contents($root . DIRECTORY_SEPARATOR . 'countries.json'), true);
$countries = $raw['3166-1'] ?? [];

$normalized = array_map(static function (array $country): array {
    return [
        'alpha_2' => $country['alpha_2'],
        'alpha_3' => $country['alpha_3'],
        'flag' => $country['flag'] ?? null,
        'name' => $country['name'],
        'numeric' => $country['numeric'],
    ];
}, $countries);

file_put_contents(
    $dataDir . DIRECTORY_SEPARATOR . 'countries.json',
    json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL,
);

copy(
    $root . DIRECTORY_SEPARATOR . 'regions.json',
    $dataDir . DIRECTORY_SEPARATOR . 'regions.json',
);

echo 'Prepared ' . count($normalized) . ' countries.' . PHP_EOL;
