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

        $dependency1 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "branches"',
        ]);
        $dependency2 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "forms"',
        ]);
        $dependency3 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `setting` WHERE `name` = "website.identity.e-mail"',
        ]);

        $this->branches = Content::find()->where(['type' => 'branches'])->cache(true, $dependency1)->all();
        $this->forms = array_values(ArrayHelper::map(Content::find()->where(['type' => 'forms'])->cache(true, $dependency2)->all(), 'id', function ($row) {
            return $row->toArray([], ['local']);
        }));
        $this->email = Setting::find()->where(['name' => 'website.identity.e-mail'])->cache(true, $dependency3)->one();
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
