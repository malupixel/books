<?php

declare(strict_types=1);

return [
    'id' => 'books-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'app\\commands',
    'components' => [
        'db' => require __DIR__ . '/db.php',
        'log' => [
            'traceLevel' => (bool) getenv('YII_DEBUG') ? 3 : 0,
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
    ],
    'params' => require __DIR__ . '/params.php',
];
