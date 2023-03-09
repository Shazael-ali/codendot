<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class ImagesSection extends Widget
{
    private $gallery;
    private $home;

    public function init()
    {
        parent::init();
        $this->gallery = Content::find()->where(['type' => 'default.gallery'])->one();
        $this->home = Content::find()->where(['type' => 'default.home'])->one();
    }

    public function run()
    {
        return $this->render('images-section.twig', [
            'gallery' => $this->gallery,
            'home' => $this->home,
        ]);
    }
}
