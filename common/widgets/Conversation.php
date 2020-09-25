<?php

namespace common\widgets;

use yii\base\Widget;

class Conversation extends Widget
{

    public function run()
    {
        return $this->render('conversation');
    }
}
