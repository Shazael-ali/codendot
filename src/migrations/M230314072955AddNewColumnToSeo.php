<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M230314072955AddNewColumnToSeo extends Migration
{
    public function safeUp()
    {
        $this->addColumn('seo', 'type', $this->enum('type', ['page', 'content']));

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M230314072955AddNewColumnToSeo cannot be reverted.\n";

        return false;
    }
}
