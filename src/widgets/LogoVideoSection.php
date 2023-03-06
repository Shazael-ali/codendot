<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class LogoVideoSection extends Widget
{
    private $homeFields;

    public function init()
    {
        parent::init();
        $this->homeFields = Content::find()->where(['type' => 'default.home'])->one();
    }

    public function run()
    {
        return $this->render('logo-video-section.twig', [
            'homeFields' => $this->homeFields,
        ]);
    }
}
