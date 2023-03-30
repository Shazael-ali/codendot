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
    private $default;
    public function init()
    {
        parent::init();

        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.home"',
        ]);

        $content = Content::find()->where(['type' => 'default.home', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();
        $this->default = $content;
    }

    public function run()
    {
        return $this->render('home-banner.twig', [
            'default' => $this->default,
        ]);
    }
}
