<?php

declare(strict_types=1);

namespace app\commands;

use app\models\Book;
use yii\console\Controller;
use yii\console\ExitCode;

final class SeedController extends Controller
{
    private const BOOKS_URL = 'https://raw.githubusercontent.com/benoitvallon/100-best-books/master/books.json';

    public function actionBooks(int $limit = 10): int
    {
        if (Book::find()->count() > 0) {
            $this->stderr("Books table is not empty. Aborting.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $raw = @file_get_contents(self::BOOKS_URL);
        if ($raw === false) {
            $this->stderr("Failed to download books.json.\n");
            return ExitCode::UNAVAILABLE;
        }

        $data = json_decode($raw, true);
        if (!is_array($data)) {
            $this->stderr("Invalid JSON payload.\n");
            return ExitCode::DATAERR;
        }

        $items = array_slice($data, 0, max($limit, 0));
        foreach ($items as $item) {
            $model = new Book();
            $model->load($item, '');
            if (!$model->save()) {
                $this->stderr('Validation failed: ' . json_encode($model->getErrors()) . "\n");
                return ExitCode::DATAERR;
            }
        }

        $this->stdout('Seeded ' . count($items) . " books.\n");
        return ExitCode::OK;
    }
}
