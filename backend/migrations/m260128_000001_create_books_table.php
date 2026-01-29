<?php

declare(strict_types=1);

use yii\db\Migration;

final class m260128_000001_create_books_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%books}}', [
            'id' => $this->primaryKey(),
            'author' => $this->string(255)->notNull(),
            'country' => $this->string(255)->notNull(),
            'imageLink' => $this->string(255)->notNull(),
            'language' => $this->string(255)->notNull(),
            'link' => $this->string(255)->notNull(),
            'pages' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'year' => $this->integer()->notNull(),
            'created_at' => $this->integer()->null(),
            'updated_at' => $this->integer()->null(),
        ]);

        $this->createIndex('idx-books-title', '{{%books}}', 'title');
        $this->createIndex('idx-books-author', '{{%books}}', 'author');
    }

    public function safeDown(): void
    {
        $this->dropIndex('idx-books-title', '{{%books}}');
        $this->dropIndex('idx-books-author', '{{%books}}');
        $this->dropTable('{{%books}}');
    }
}
