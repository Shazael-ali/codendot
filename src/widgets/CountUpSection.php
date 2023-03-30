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
    private $default;

    public function init()
    {
        parent::init();

        $dependency1 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.home"',
        ]);
        $dependency2 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `setting` WHERE `name` LIKE "website.counters%"',
        ]);

        $this->default = Content::find()->where(['type' => 'default.home'])->cache(true, $dependency1)->one();
        $this->settings = ArrayHelper::map(Setting::find()->where(new Expression('name like :startWith', [":startWith" => "website.counters%"]))->andWhere(['type' => SettingType::SYSTEM->value])->cache(true, $dependency2)->all(), 'name', 'value');
    }

    public function run()
    {
        return $this->render('count-up-section.twig', [
            'settings' => $this->settings,
            'default' => $this->default,
        ]);
    }
}
