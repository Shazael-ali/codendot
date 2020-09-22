<?php

use cnd\core\components\Migration;

/**
 * Class m200922_073056_add_seo_table
 */
class m200922_073056_add_seo_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('seo', [
            'id' => $this->primaryKey(),
            'code' => $this->string()->unique(),
            'name' => $this->string(),
            'title' => $this->string(),
            'description' => $this->text(),
            'keywords' => $this->text(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200922_073056_add_seo_table cannot be reverted.\n";

        return false;
    }
}
