<?php

declare(strict_types=1);

use console\models\BaseMigration;

class m261123_202849_create_chronicle_tables extends BaseMigration
{
    public function safeUp(): void
    {
        $this->createTable('{{%chronicles_category}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'image' => $this->string(),
            'slug' => $this->string(),
            'sort' => $this->integer(),
            'status' => $this->boolean(),
            'comment' => $this->text(),
            'description' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], $this->getTableOptions());

        $this->createIndex('idx-chronicles_category-id', '{{%chronicles_category}}', 'id');
        $this->createIndex('idx-chronicles_category-name', '{{%chronicles_category}}', 'name');
        $this->createIndex('idx-chronicles_category-slug', '{{%chronicles_category}}', 'slug');
        $this->createIndex('idx-chronicles_category-image', '{{%chronicles_category}}', 'image');
        $this->createIndex('idx-chronicles_category-sort', '{{%chronicles_category}}', 'sort');
        $this->createIndex('idx-chronicles_category-status', '{{%chronicles_category}}', 'status');
        $this->createIndex('idx-chronicles_category-created_at', '{{%chronicles_category}}', 'created_at');
        $this->createIndex('idx-chronicles_category-updated_at', '{{%chronicles_category}}', 'updated_at');
        $this->createIndex('idx-chronicles_category-created_by', '{{%chronicles_category}}', 'created_by');
        $this->createIndex('idx-chronicles_category-updated_by', '{{%chronicles_category}}', 'updated_by');
        
        $this->createTable('{{%chronicles}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'category_id' => $this->integer()->notNull(),
            'slug' => $this->string(),
            'image' => $this->string(),
            'sort' => $this->integer(),
            'status' => $this->boolean(),
            'comment' => $this->text(),
            'description' => $this->text(),
            'published_at' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], $this->getTableOptions());

        $this->createIndex('idx-chronicles-id', '{{%chronicles}}', 'id');
        $this->createIndex('idx-chronicles-name', '{{%chronicles}}', 'name');
        $this->createIndex('idx-chronicles-category_id', '{{%chronicles}}', 'category_id');
        $this->createIndex('idx-chronicles-slug', '{{%chronicles}}', 'slug');
        $this->createIndex('idx-chronicles-image', '{{%chronicles}}', 'image');
        $this->createIndex('idx-chronicles-sort', '{{%chronicles}}', 'sort');
        $this->createIndex('idx-chronicles-status', '{{%chronicles}}', 'status');
        $this->createIndex('idx-chronicles-published_at', '{{%chronicles}}', 'published_at');
        $this->createIndex('idx-chronicles-created_at', '{{%chronicles}}', 'created_at');
        $this->createIndex('idx-chronicles-updated_at', '{{%chronicles}}', 'updated_at');
        $this->createIndex('idx-chronicles-created_by', '{{%chronicles}}', 'created_by');
        $this->createIndex('idx-chronicles-updated_by', '{{%chronicles}}', 'updated_by');
        
        $this->addForeignKey(
            'fk-chronicles-chronicles_category',
            '{{%chronicles}}',
            'category_id',
            '{{%chronicles_category}}',
            'id',
            'CASCADE',
            'RESTRICT'
        );
        
        $this->createTable('{{%chronicles_media}}', [
            'id' => $this->primaryKey(),
            'chronicle_id' => $this->integer()->notNull(),
            'sort' => $this->integer(),
            'media' => $this->string()->notNull(),
            'media_type' => $this->string()->notNull(),
        ], $this->getTableOptions());

        $this->createIndex('idx-chronicles_media-id', '{{%chronicles_media}}', 'id');
        $this->createIndex('idx-chronicles_media-chronicle_id', '{{%chronicles_media}}', 'chronicle_id');
        $this->createIndex('idx-chronicles_media-sort', '{{%chronicles_media}}', 'sort');
        $this->createIndex('idx-chronicles_media-media', '{{%chronicles_media}}', 'media');
        $this->createIndex('idx-chronicles_media-media_type', '{{%chronicles_media}}', 'media_type');
        
        $this->addForeignKey(
            'fk-chronicles_media-chronicles',
            '{{%chronicles_media}}',
            'chronicle_id',
            '{{%chronicles}}',
            'id',
            'CASCADE',
            'RESTRICT'
        );
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%chronicles_media}}');
        $this->dropTable('{{%chronicles}}');
        $this->dropTable('{{%chronicles_category}}');
    }
}
