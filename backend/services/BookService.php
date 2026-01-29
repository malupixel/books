<?php

declare(strict_types=1);

namespace app\services;

use app\models\Book;
use app\services\contracts\BookServiceInterface;
use app\services\contracts\ImageStorageInterface;
use yii\web\ServerErrorHttpException;
use yii\web\UploadedFile;

final class BookService implements BookServiceInterface
{
    private ImageStorageInterface $imageStorage;

    public function __construct(ImageStorageInterface $imageStorage)
    {
        $this->imageStorage = $imageStorage;
    }

    public function create(array $data, UploadedFile $image): Book
    {
        $model = new Book();
        $model->load($data, '');

        $filename = $this->imageStorage->generateFilename($image->extension);
        $model->imageLink = 'image/' . $filename;

        if (!$model->validate()) {
            return $model;
        }

        try {
            $this->imageStorage->save($image, $filename);
        } catch (\Throwable $exception) {
            throw new ServerErrorHttpException('Failed to save uploaded image.');
        }

        if (!$model->save(false)) {
            $this->imageStorage->delete($filename);
            throw new ServerErrorHttpException('Failed to save book.');
        }

        return $model;
    }
}
