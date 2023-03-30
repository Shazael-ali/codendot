<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class TestimonialsSection extends Widget
{
    private $testimonials;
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
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "testimonials"',
        ]);
        $this->testimonials = Content::find()->where(['type' => 'testimonials'])->cache(true, $dependency2)->all();
        $this->home = Content::find()->where(['type' => 'default.home'])->cache(true, $dependency1)->one();
    }

    public function run()
    {
        return $this->render('testimonials-section.twig', [
            'testimonials' => $this->testimonials,
            'home' => $this->home,

        ]);
    }
}
