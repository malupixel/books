<?php

declare(strict_types=1);

namespace app\services\contracts;

use yii\web\UploadedFile;

interface ImageStorageInterface
{
    public function generateFilename(?string $extension): string;

    public function save(UploadedFile $file, string $filename): void;

    public function delete(string $filename): void;

    public function exists(string $filename): bool;

    public function path(string $filename): string;

    public function mimeType(string $filename): string;
}
