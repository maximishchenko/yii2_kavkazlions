<?php

use yii\db\Migration;

class m261213_135951_add_parallax_image_field_into_chronicles_category_table extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%chronicles_category}}', 'parallax_image', $this->string());
        $this->addColumn('{{%chronicles_category}}', 'parallax_text', $this->text());
        $this->createIndex('idx-chronicles_category-parallax_image', '{{%chronicles_category}}', 'parallax_image');
    }
    
    public function safeDown()
    {
        $this->dropColumn('{{%chronicles_category}}', 'parallax_text');
        $this->dropColumn('{{%chronicles_category}}', 'parallax_image');
    }
}
