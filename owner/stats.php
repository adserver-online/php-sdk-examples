<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../init.php';

use Adserver\Api\ReportsApi;

echo 'Stats report', PHP_EOL;

$api = new ReportsApi(null, $conf);

$stats = $api->getStats('2024-01-02', '2024-02-02', 'day', null, 'UTC');

foreach ($stats as $row) {
    echo $row->getDimension(), ' ', $row->getImpressions(), ' ', $row->getClicks(), PHP_EOL;
}
