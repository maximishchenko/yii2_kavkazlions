<?php

declare(strict_types=1);

use console\models\BaseMigration;

final class m261217_191000_add_coordinates_to_events extends BaseMigration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%events}}', 'latitude', (string) $this->decimal(10, 7));
        $this->addColumn('{{%events}}', 'longitude', (string) $this->decimal(10, 7));
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%events}}', 'longitude');
        $this->dropColumn('{{%events}}', 'latitude');
    }
}
