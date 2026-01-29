<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

final class Book extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%books}}';
    }

    public function rules(): array
    {
        return [
            [['author', 'country', 'imageLink', 'language', 'link', 'title'], 'trim'],
            [['author', 'country', 'imageLink', 'language', 'link', 'title', 'pages', 'year'], 'required'],
            [['author', 'country', 'imageLink', 'language', 'link', 'title'], 'string', 'max' => 255],
            ['link', 'url'],
            ['pages', 'integer', 'min' => 1],
            ['year', 'integer', 'min' => -3000, 'max' => 2100],
        ];
    }

    public function fields(): array
    {
        return [
            'author',
            'country',
            'imageLink',
            'language',
            'link',
            'pages',
            'title',
            'year',
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'author' => 'Author',
            'country' => 'Country',
            'imageLink' => 'Image',
            'language' => 'Language',
            'link' => 'Link',
            'pages' => 'Pages',
            'title' => 'Title',
            'year' => 'Year',
        ];
    }
}
