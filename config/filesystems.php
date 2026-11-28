<?php
declare(strict_types=1);

return [
    'disks' => [
        'local' => [
            'driver' => 'local',
            // Keep existing exports reachable after the Laravel 12 upgrade.
            'root' => storage_path('app'),
            'throw' => false,
        ],
    ],
];
