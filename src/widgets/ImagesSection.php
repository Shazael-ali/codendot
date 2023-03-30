<?php

namespace app\widgets;

use app\enums\ContentStatus;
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

        $dependency1 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.home"',
        ]);

        $dependency2 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.gallery"',
        ]);
        $this->home = Content::find()->where(['type' => 'default.home', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency1)->one();
        $this->gallery = Content::find()->where(['type' => 'default.gallery', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency2)->one();
    }

    public function run()
    {
        return $this->render('images-section.twig', [
            'home' => $this->home,
            'gallery' => $this->gallery,
        ]);
    }
}
