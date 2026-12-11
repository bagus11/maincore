<?php
// Copy this file to config.local.php and fill it in. config.local.php is not committed.
return [
    // The work_order database: users are read from it, and the portal's own table lives in it.
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'work_order',
        'user' => '',
        'pass' => '',
    ],

    // NIKs that may sign in to the CMS. Anyone else is refused, even with a correct password.
    'admins' => [100140],

    // Minutes without activity before a CMS session ends.
    'idle_minutes' => 30,
];
