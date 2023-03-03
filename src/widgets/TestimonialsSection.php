<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class TestimonialsSection extends Widget
{
    private $testimonials;

    public function init()
    {
        parent::init();
        $this->testimonials = Content::find()->where(['type' => 'testimonials'])->all();
    }

    public function run()
    {
        return $this->render('testimonials-section.twig', [
            'testimonials' => $this->testimonials,
        ]);
    }
}
