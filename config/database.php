<?php

return [
    'db' => [
        'host' => '127.0.0.1',
        'dbname' => 'qeefg_auth',
        'username' => 'root',
        'password' => '',
        'port' => 3306,
        'charset' => 'utf8mb4',
        'prefix' => 'qf_',
    ],
    'site' => [
        'name' => 'QEEFG授权站',
        'title' => 'QEEFG授权站 - 便捷快速的授权管理系统',
        'keywords' => '授权管理,软件授权,license,QEEFG',
        'description' => 'QEEFG授权站 - 便捷快速的授权管理系统',
        'icp' => '',
        'copyright' => '2024-2026 QEEFG. All rights reserved.',
    ],
    'auth' => [
        'token_expire' => 86400,
        'login_attempts' => 5,
        'login_lock_time' => 1800,
        'captcha_enable' => true,
        'register_enable' => true,
        'email_verify' => false,
    ],
];
