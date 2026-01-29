<?php

declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '5432';
$dbName = getenv('DB_NAME') ?: 'books';

return [
    'class' => yii\db\Connection::class,
    'dsn' => "pgsql:host={$host};port={$port};dbname={$dbName}",
    'username' => getenv('DB_USER') ?: 'books',
    'password' => getenv('DB_PASSWORD') ?: 'books',
    'charset' => 'utf8',
];
