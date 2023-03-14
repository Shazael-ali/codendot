<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M230313062152SeoTable extends Migration
{
    public function safeUp()
    {
        $this->createTable('seo', [
            'id' => $this->primaryKey(),
            'target' => $this->string()->unique(),
            'slug' => $this->string()->unique(),
            'title' => $this->text(),
            'description' => $this->text(),
            'keywords' => $this->text(),
        ]);
        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M230313062152SeoTable cannot be reverted.\n";

        return false;
    }
}
