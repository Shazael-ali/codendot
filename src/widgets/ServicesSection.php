<?php

namespace app\widgets;

use app\enums\ContentStatus;
use yii\base\Widget;
use app\models\Content;

class ServicesSection extends Widget
{
    public $default;
    public function init()
    {
        parent::init();
    }

    public function getServices()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "global-services"',
        ]);

        $content = Content::find()->where(['type' => 'global-services', 'status' => ContentStatus::ACTIVE->value])->orderBy(['position' => SORT_ASC])->cache(true, $dependency)->all();
        return $content;
    }

    public function run()
    {
        return $this->render('services-section.twig', [
            'services' => $this->getServices(),
            'default' => $this->default
        ]);
    }
}
