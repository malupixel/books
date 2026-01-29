<?php

declare(strict_types=1);

namespace app\services\contracts;

use app\models\Book;
use yii\web\UploadedFile;

interface BookServiceInterface
{
    public function create(array $data, UploadedFile $image): Book;
}
