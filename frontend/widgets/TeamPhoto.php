<?php

namespace frontend\widgets;

use yii\base\Widget;

class TeamPhoto extends Widget
{

    public function run()
    {
        return $this->render('team-photo');
    }
}
