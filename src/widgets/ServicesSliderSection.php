<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class ServicesSliderSection extends Widget
{


    public function init()
    {
        parent::init();
    }

    public function run()
    {
        return $this->render('services-slider-section.twig', []);
    }
}
