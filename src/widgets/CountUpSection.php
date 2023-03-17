<?php

namespace app\widgets;

use app\enums\SettingType;
use yii\base\Widget;
use app\models\Setting;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

class CountUpSection extends Widget
{
    private $settings;

    public function init()
    {
        parent::init();
        $this->settings = ArrayHelper::map(Setting::find()->where(new Expression('name like :startWith', [":startWith" => "website.counters%"]))->andWhere(['type' => SettingType::SYSTEM->value])->all(), 'name', 'value');
    }

    public function run()
    {
        return $this->render('count-up-section.twig', [
            'settings' => $this->settings
        ]);
    }
}
