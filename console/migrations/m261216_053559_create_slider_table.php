<?php
declare(strict_types=1);

use console\models\BaseMigration;

final class m261216_053559_create_slider_table extends BaseMigration
{
    public function safeUp(): void
    {
        $this->createTable('{{%slider}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'media' => $this->string()->notNull(),
            'media_type' => $this->string()->notNull(),
            'url' => $this->string(),
            'url_target' => $this->string(),
            'comment' => $this->text(),
            'description' => $this->text(),
            'sort' => $this->integer(),
            'status' => $this->smallInteger(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], self::getTableOptions());

        $this->createIndex('idx-slider-id', '{{%slider}}', 'id');
        $this->createIndex('idx-slider-name', '{{%slider}}', 'name');
        $this->createIndex('idx-slider-media', '{{%slider}}', 'media');
        $this->createIndex('idx-slider-media_type', '{{%slider}}', 'media_type');
        $this->createIndex('idx-slider-url', '{{%slider}}', 'url');
        $this->createIndex('idx-slider-url_target', '{{%slider}}', 'url_target');
        $this->createIndex('idx-slider-sort', '{{%slider}}', 'sort');
        $this->createIndex('idx-slider-status', '{{%slider}}', 'status');
        $this->createIndex('idx-slider-created_at', '{{%slider}}', 'created_at');
        $this->createIndex('idx-slider-updated_at', '{{%slider}}', 'updated_at');
        $this->createIndex('idx-slider-created_by', '{{%slider}}', 'created_by');
        $this->createIndex('idx-slider-updated_by', '{{%slider}}', 'updated_by');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%slider}}');
    }
}
