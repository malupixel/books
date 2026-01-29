<?php

declare(strict_types=1);

return [
    'id' => 'books-api',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'app\\controllers',
    'container' => [
        'definitions' => [
            \app\services\contracts\ImageStorageInterface::class => [
                'class' => \app\services\LocalImageStorage::class,
                '__construct()' => ['@app/storage/image'],
            ],
            \app\services\contracts\BookServiceInterface::class => \app\services\BookService::class,
            \app\controllers\BookController::class => [
                'bookService' => \yii\di\Instance::of(\app\services\contracts\BookServiceInterface::class),
                'imageStorage' => \yii\di\Instance::of(\app\services\contracts\ImageStorageInterface::class),
            ],
        ],
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => getenv('COOKIE_VALIDATION_KEY') ?: 'change-me',
            'parsers' => [
                'application/json' => yii\web\JsonParser::class,
            ],
            'baseUrl' => '/api',
            'scriptUrl' => '/api/index.php',
        ],
        'response' => [
            'format' => yii\web\Response::FORMAT_JSON,
            'charset' => 'UTF-8',
            'on beforeSend' => static function ($event): void {
                /** @var yii\web\Response $response */
                $response = $event->sender;

                if ($response->isSuccessful) {
                    return;
                }

                $data = $response->data;
                $message = null;

                if (is_array($data)) {
                    if (isset($data['error'])) {
                        $message = $data['error'];
                    } elseif (isset($data['message'])) {
                        $message = $data['message'];
                    } elseif (isset($data[0]['message'])) {
                        $message = $data[0]['message'];
                    }
                } elseif (is_string($data)) {
                    $message = $data;
                }

                $payload = [
                    'error' => $message ?: 'Request failed.',
                    'code' => $response->statusCode,
                ];

                if ($response->statusCode === 422) {
                    $payload['error'] = $message ?: 'Validation failed.';
                    if (is_array($data) && isset($data['errors'])) {
                        $payload['errors'] = $data['errors'];
                    } elseif (is_array($data)) {
                        $payload['errors'] = $data;
                    }
                }

                $response->data = $payload;
            },
        ],
        'db' => require __DIR__ . '/db.php',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                [
                    'class' => yii\rest\UrlRule::class,
                    'controller' => ['book'],
                    'extraPatterns' => [
                        'GET image/<name>' => 'image',
                    ],
                    'pluralize' => true,
                ],
            ],
        ],
        'user' => [
            'identityClass' => app\models\User::class,
            'enableAutoLogin' => false,
            'enableSession' => false,
            'loginUrl' => null,
        ],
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
