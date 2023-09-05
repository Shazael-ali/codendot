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
    private $slides;
    public function init()
    {
        parent::init();

        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "slide"',
        ]);

        $this->slides = Content::find()->where(['type' => 'slide', 'status' => ContentStatus::ACTIVE->value])->orderBy(['position' => SORT_ASC, 'updated_at' => SORT_DESC])->cache(true, $dependency)->all();
    }

    public function run()
    {
        return $this->render('home-banner.twig', [
            'slides' => $this->slides,
            'default' => $this->default
        ]);
    }
}
