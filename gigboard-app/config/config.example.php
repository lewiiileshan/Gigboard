<?php
// Copy this file to config.php and adjust the database credentials for your environment.
// The defaults below match a typical local XAMPP installation.
return [
    'app_name' => 'GigBoard KE',

    'db' => [
        'dsn'      => 'mysql:host=127.0.0.1;dbname=gigboard;charset=utf8mb4',
        'user'     => 'root',
        'password' => '',
    ],

    'session_name'     => 'gigboard_session',
    'password_min_len' => 8,
];
