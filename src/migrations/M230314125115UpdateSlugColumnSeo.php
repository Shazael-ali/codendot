<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M230314125115UpdateSlugColumnSeo extends Migration
{
    public function safeUp()
    {
        $this->alterColumn('seo', 'slug', $this->string()->defaultValue(''));

        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M230314125115UpdateSlugColumnSeo cannot be reverted.\n";

        return false;
    }
}
