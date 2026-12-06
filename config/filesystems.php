<?php

return [
    'default' => 'local',
    'disks' => [
        'local' => ['driver' => 'local', 'root' => storage_path('app'), 'throw' => false],
        // Disimpan langsung di public/storage, jadi tidak perlu "php artisan storage:link"
        'public' => ['driver' => 'local', 'root' => public_path('storage'), 'url' => '/storage', 'visibility' => 'public', 'throw' => false],
    ],
    'links' => [],
];
