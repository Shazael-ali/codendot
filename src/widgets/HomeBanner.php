<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class HomeBanner extends Widget
{
    public function init()
    {
        parent::init();
    }

    public function run()
    {
        return $this->render('home-banner.twig', []);
    }
}
