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
    public $default;

    public function init()
    {
        parent::init();

        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.gallery"',
        ]);
        $this->gallery = Content::find()->where(['type' => 'default.gallery', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();
    }

    public function run()
    {
        return $this->render('images-section.twig', [
            'home' => $this->default,
            'gallery' => $this->gallery,
        ]);
    }
}
