<?php

namespace app\widgets;

use app\enums\ContentStatus;
use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

class HomeBanner extends Widget
{
    public $default;
    public function init()
    {
        parent::init();
    }

    public function run()
    {
        return $this->render('home-banner.twig', [
            'default' => $this->default,
        ]);
    }
}
