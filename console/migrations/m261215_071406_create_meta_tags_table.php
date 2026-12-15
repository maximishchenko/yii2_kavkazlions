<?php

declare(strict_types=1);

use console\models\BaseMigration;

final class m261215_071406_create_meta_tags_table extends BaseMigration
{
    public function safeUp(): void
    {
        $this->createTable('{{%meta_tags}}', [
            'id' => $this->primaryKey(),
            'url' => $this->string()->unique(),
            'meta_title' => $this->string(),
            'meta_keywords' => $this->string(),
            'meta_description' => $this->text(),
            'og_title' => $this->string(),
            'og_description' => $this->text(),
            'og_image' => $this->string(),
            'og_url' => $this->string(),
            'og_sitename' => $this->string(),
            'og_type' => $this->string(),
            'sort' => $this->integer(),
            'status' => $this->smallInteger(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], self::getTableOptions());

        $this->createIndex('idx-meta_tags-id', '{{%meta_tags}}', 'id');
        $this->createIndex('idx-meta_tags-url', '{{%meta_tags}}', 'url');
        $this->createIndex('idx-meta_tags-meta_title', '{{%meta_tags}}', 'meta_title');
        $this->createIndex('idx-meta_tags-meta_keywords', '{{%meta_tags}}', 'meta_keywords');
        $this->createIndex('idx-meta_tags-og_title', '{{%meta_tags}}', 'og_title');
        $this->createIndex('idx-meta_tags-og_image', '{{%meta_tags}}', 'og_image');
        $this->createIndex('idx-meta_tags-og_url', '{{%meta_tags}}', 'og_url');
        $this->createIndex('idx-meta_tags-og_sitename', '{{%meta_tags}}', 'og_sitename');
        $this->createIndex('idx-meta_tags-og_type', '{{%meta_tags}}', 'og_type');
        $this->createIndex('idx-meta_tags-sort', '{{%meta_tags}}', 'sort');
        $this->createIndex('idx-meta_tags-status', '{{%meta_tags}}', 'status');
        $this->createIndex('idx-meta_tags-created_at', '{{%meta_tags}}', 'created_at');
        $this->createIndex('idx-meta_tags-updated_at', '{{%meta_tags}}', 'updated_at');
        $this->createIndex('idx-meta_tags-created_by', '{{%meta_tags}}', 'created_by');
        $this->createIndex('idx-meta_tags-updated_by', '{{%meta_tags}}', 'updated_by');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%meta_tags}}');
    }
}
