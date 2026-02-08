<?php

return [
    'install' => [
        'commands' => [
            // ['name' => 'app:npmbuild', 'description' => 'Build frontend assets', 'risk' => 'low'],
        ],
        'migrations' => [
            '2026_02_08_000000_register_taskboard_extension.php',
            '2026_02_08_000001_create_task_board_tables.php',
            '2026_02_08_000002_seed_task_board_tables.php'
        ],
    ],
    'uninstall' => [
        'commands' => [],
        'migrations' => [
            '2026_02_08_000000_register_taskboard_extension.php',
            '2026_02_08_000001_create_task_board_tables.php',
            '2026_02_08_000002_seed_task_board_tables.php'
        ],
    ],
];
