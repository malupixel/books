<?php

declare(strict_types=1);

namespace app\services;

use app\services\contracts\ImageStorageInterface;
use Yii;
use yii\base\RuntimeException;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

final class LocalImageStorage implements ImageStorageInterface
{
    private string $basePath;

    public function __construct(string $basePath)
    {
        $this->basePath = Yii::getAlias($basePath);
    }

    public function generateFilename(?string $extension): string
    {
        $safeExtension = $extension ? strtolower($extension) : 'bin';
        return Yii::$app->security->generateRandomString(16) . '.' . $safeExtension;
    }

    public function save(UploadedFile $file, string $filename): void
    {
        FileHelper::createDirectory($this->basePath);

        $path = $this->path($filename);
        if (!$file->saveAs($path)) {
            throw new RuntimeException('Failed to save uploaded image.');
        }
    }

    public function delete(string $filename): void
    {
        $path = $this->path($filename);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    public function exists(string $filename): bool
    {
        return is_file($this->path($filename));
    }

    public function path(string $filename): string
    {
        $safeName = basename($filename);
        return $this->basePath . DIRECTORY_SEPARATOR . $safeName;
    }

    public function mimeType(string $filename): string
    {
        return FileHelper::getMimeType($this->path($filename)) ?: 'application/octet-stream';
    }
}
