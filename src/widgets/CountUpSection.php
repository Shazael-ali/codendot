<?php

namespace app\widgets;

use app\enums\SettingType;
use yii\base\Widget;
use app\models\Setting;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use app\models\Content;

class CountUpSection extends Widget
{
    private $settings;
    public $default;

    public function init()
    {
        parent::init();


        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `setting` WHERE `name` LIKE "website.counters%"',
        ]);

        $this->settings = ArrayHelper::map(Setting::find()->where(new Expression('name like :startWith', [":startWith" => "website.counters%"]))->andWhere(['type' => SettingType::SYSTEM->value])->cache(true, $dependency)->all(), 'name', 'value');
    }

    public function run()
    {
        return $this->render('count-up-section.twig', [
            'settings' => $this->settings,
            'default' => $this->default,
        ]);
    }
}
