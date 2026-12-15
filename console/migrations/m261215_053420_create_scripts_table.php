<?php

declare(strict_types=1);

use console\models\BaseMigration;

final class m261215_053420_create_scripts_table extends BaseMigration
{
    public function safeUp(): void
    {
        $this->createTable('{{%scripts}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->unique(),
            'position' => $this->string(50),
            'code' => $this->text(),
            'sort' => $this->integer(),
            'status' => $this->smallInteger(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], self::getTableOptions());

        $this->createIndex('idx-script-id', '{{%scripts}}', 'id');
        $this->createIndex('idx-script-name', '{{%scripts}}', 'name');
        $this->createIndex('idx-script-position', '{{%scripts}}', 'position');
        $this->createIndex('idx-script-sort', '{{%scripts}}', 'sort');
        $this->createIndex('idx-script-status', '{{%scripts}}', 'status');
        $this->createIndex('idx-script-created_at', '{{%scripts}}', 'created_at');
        $this->createIndex('idx-script-updated_at', '{{%scripts}}', 'updated_at');
        $this->createIndex('idx-script-created_by', '{{%scripts}}', 'created_by');
        $this->createIndex('idx-script-updated_by', '{{%scripts}}', 'updated_by');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%scripts}}');
    }
}
