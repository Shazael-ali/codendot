<?php

namespace app\migrations;

use app\components\inherits\db\Migration;

class M230314125411UpdateSlugColumnSeo2 extends Migration
{
    public function safeUp()
    {
        $this->dropColumn('seo', 'slug');
        $this->addColumn('seo', 'slug', $this->string()->unique());
        $this->createRelations();

        return true;
    }

    public function safeDown()
    {
        echo "M230314125411UpdateSlugColumnSeo2 cannot be reverted.\n";

        return false;
    }
}
