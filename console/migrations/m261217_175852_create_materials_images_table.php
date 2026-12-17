<?php
declare(strict_types=1);

use console\models\BaseMigration;

final class m261217_175852_create_materials_images_table extends BaseMigration
{
    public function safeUp(): void
    {
        $this->createTable('{{%materials_images}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'image' => $this->string(),
            'comment' => $this->text(), 
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], self::getTableOptions());

        $this->createIndex('idx-materials_images-id', '{{%materials_images}}', 'id');
        $this->createIndex('idx-materials_images-name', '{{%materials_images}}', 'name');
        $this->createIndex('idx-materials_images-image', '{{%materials_images}}', 'image');
        $this->createIndex('idx-materials_images-created_at', '{{%materials_images}}', 'created_at');
        $this->createIndex('idx-materials_images-updated_at', '{{%materials_images}}', 'updated_at');
        $this->createIndex('idx-materials_images-created_by', '{{%materials_images}}', 'created_by');
        $this->createIndex('idx-materials_images-updated_by', '{{%materials_images}}', 'updated_by');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%materials_images}}');
    }
}
