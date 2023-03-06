<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

class HomeBanner extends Widget
{
    private $fields;
    public function init()
    {
        parent::init();
        $content = Content::find()->where(['type' => 'default.home'])->one();
        $this->fields = $content->attrs;
    }

    public function run()
    {
        return $this->render('home-banner.twig', [
            'fields' => $this->fields,
        ]);
    }
}
