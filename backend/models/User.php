<?php

declare(strict_types=1);

namespace app\models;

use yii\web\IdentityInterface;

final class User implements IdentityInterface
{
    public static function findIdentity($id): ?self
    {
        return null;
    }

    public static function findIdentityByAccessToken($token, $type = null): ?self
    {
        return null;
    }

    public static function findByUsername(string $username): ?self
    {
        return null;
    }

    public function getId(): ?int
    {
        return null;
    }

    public function getAuthKey(): string
    {
        return '';
    }

    public function validateAuthKey($authKey): bool
    {
        return false;
    }
}
