<?php

declare(strict_types=1);

use console\models\BaseMigration;

final class m261214_105134_create_events_table extends BaseMigration
{
    public function safeUp(): void
    {
        $this->createTable('{{%events}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'location' => $this->string()->notNull(),
            'age_from' => $this->integer()->notNull(),
            'age_to' => $this->integer()->notNull(),
            'level' => $this->string(),
            'date_start' => $this->integer()->notNull(),
            'date_end' => $this->integer()->notNull(),
            'image' => $this->string(),
            'slug' => $this->string(),
            'sort' => $this->integer(),
            'status' => $this->boolean(),
            'description' => $this->text(),
            'comment' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], $this->getTableOptions());

        $this->createIndex('idx-events-id', '{{%events}}', 'id');
        $this->createIndex('idx-events-name', '{{%events}}', 'name');
        $this->createIndex('idx-events-location', '{{%events}}', 'location');
        $this->createIndex('idx-events-age_from', '{{%events}}', 'age_from');
        $this->createIndex('idx-events-age_to', '{{%events}}', 'age_to');
        $this->createIndex('idx-events-level', '{{%events}}', 'level');
        $this->createIndex('idx-events-date_start', '{{%events}}', 'date_start');
        $this->createIndex('idx-events-date_end', '{{%events}}', 'date_end');
        $this->createIndex('idx-events-image', '{{%events}}', 'image');
        $this->createIndex('idx-events-slug', '{{%events}}', 'slug');
        $this->createIndex('idx-events-sort', '{{%events}}', 'sort');
        $this->createIndex('idx-events-status', '{{%events}}', 'status');
        $this->createIndex('idx-events-created_at', '{{%events}}', 'created_at');
        $this->createIndex('idx-events-updated_at', '{{%events}}', 'updated_at');
        $this->createIndex('idx-events-created_by', '{{%events}}', 'created_by');
        $this->createIndex('idx-events-updated_by', '{{%events}}', 'updated_by');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%events}}');
    }
}
