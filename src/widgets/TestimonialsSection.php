<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class TestimonialsSection extends Widget
{
    private $testimonials;
    public $default;

    public function init()
    {
        parent::init();

        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "testimonials"',
        ]);
        $this->testimonials = Content::find()->where(['type' => 'testimonials'])->orderBy(['position' => SORT_ASC])->cache(true, $dependency)->all();
    }

    public function run()
    {
        return $this->render('testimonials-section.twig', [
            'testimonials' => $this->testimonials,
            'home' => $this->default,

        ]);
    }
}
