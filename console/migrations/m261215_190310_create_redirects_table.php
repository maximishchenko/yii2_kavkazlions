<?php
declare(strict_types=1);

use console\models\BaseMigration;

final class m261215_190310_create_redirects_table extends BaseMigration
{
    public function safeUp(): void
    {
        $this->createTable('{{%redirects}}', [
            'id' => $this->primaryKey(),
            'source_url' => $this->string()->notNull(),
            'destination_url' => $this->string()->notNull(),
            'redirect_code' => $this->integer()->notNull(),
            'comment' => $this->text(),
            'sort' => $this->integer(),
            'status' => $this->smallInteger(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ], self::getTableOptions());
        
        $this->createIndex('idx-redirects-id', '{{%redirects}}', 'id');
        $this->createIndex('idx-redirects-source_url', '{{%redirects}}', 'source_url');
        $this->createIndex('idx-redirects-destination_url', '{{%redirects}}', 'destination_url');
        $this->createIndex('idx-redirects-redirect_code', '{{%redirects}}', 'redirect_code');
        $this->createIndex('idx-redirects-sort', '{{%redirects}}', 'sort');
        $this->createIndex('idx-redirects-status', '{{%redirects}}', 'status');
        $this->createIndex('idx-redirects-created_at', '{{%redirects}}', 'created_at');
        $this->createIndex('idx-redirects-updated_at', '{{%redirects}}', 'updated_at');
        $this->createIndex('idx-redirects-created_by', '{{%redirects}}', 'created_by');
        $this->createIndex('idx-redirects-updated_by', '{{%redirects}}', 'updated_by');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%redirects}}');
    }
}
