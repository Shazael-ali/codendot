<?php

namespace app\widgets;

use app\enums\ContentStatus;
use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class ContactWidget extends Widget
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

        $this->branches = Content::find()->where(['type' => 'branches', 'status' => ContentStatus::ACTIVE->value])->orderBy(['position' => SORT_ASC])->cache(true, $dependency1)->all();
        $this->forms = array_values(ArrayHelper::map(Content::find()->where(['type' => 'forms', 'status' => ContentStatus::ACTIVE->value])->orderBy(['position' => SORT_ASC])->cache(true, $dependency2)->all(), 'id', function ($row) {
            return $row->toArray([], ['local']);
        }));
        $this->email = Setting::find()->where(['name' => 'website.identity.e-mail'])->one();
    }

    public function run()
    {
        return $this->render('contact-view.twig', [
            'branches' => $this->branches,
            'forms' => $this->forms,
            'email' => $this->email,
        ]);
    }
}
