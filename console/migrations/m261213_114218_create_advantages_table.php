<?php


declare(strict_types=1);

use console\models\BaseMigration;

final class m261213_114218_create_advantages_table extends BaseMigration
{
    public function safeUp(): void
    {
        $this->createTable('{{%advantages}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'image' => $this->string(),
            'slug' => $this->string(),
            'sort' => $this->integer(),
            'status' => $this->boolean(),
            'comment' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], $this->getTableOptions());

        $this->createIndex('idx-advantages-id', '{{%advantages}}', 'id');
        $this->createIndex('idx-advantages-name', '{{%advantages}}', 'name');
        $this->createIndex('idx-advantages-slug', '{{%advantages}}', 'slug');
        $this->createIndex('idx-advantages-image', '{{%advantages}}', 'image');
        $this->createIndex('idx-advantages-sort', '{{%advantages}}', 'sort');
        $this->createIndex('idx-advantages-status', '{{%advantages}}', 'status');
        $this->createIndex('idx-advantages-created_at', '{{%advantages}}', 'created_at');
        $this->createIndex('idx-advantages-updated_at', '{{%advantages}}', 'updated_at');
        $this->createIndex('idx-advantages-created_by', '{{%advantages}}', 'created_by');
        $this->createIndex('idx-advantages-updated_by', '{{%advantages}}', 'updated_by');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%advantages}}');
    }
}
