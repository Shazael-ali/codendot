<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class ServicesSliderSection extends Widget
{
    private $branches;
    private $forms;
    private $email;

    public function init()
    {
        parent::init();
        $this->branches = Content::find()->where(['type' => 'branches'])->all();
        $this->forms = array_values(ArrayHelper::map(Content::find()->where(['type' => 'forms'])->all(), 'id', function ($row) {
            return $row->toArray([], ['local']);
        }));
        $this->email = Setting::find()->where(['name' => 'website.identity.e-mail'])->one();
    }

    public function run()
    {
        return $this->render('services-slider-section.twig', [
            'branches' => $this->branches,
            'forms' => $this->forms,
            'email' => $this->email,
        ]);
    }
}
