<?php

namespace app\widgets;

use app\enums\SettingType;
use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

class Footer extends Widget
{
    private $branches;
    private $socialMedias;
    private $identity;
    private $footer;

    public function init()
    {
        parent::init();

        $dependency1 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "branches"',
        ]);
        $dependency2 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.footer"',
        ]);
        $dependency3 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `setting` WHERE `name` LIKE "website.social-medias%"',
        ]);
        $dependency4 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `setting` WHERE `name` LIKE "website.identity%"',
        ]);


        $this->branches = Content::find()->where(['type' => 'branches'])->orderBy(['position' => SORT_ASC])->cache(true, $dependency1)->all();
        $this->footer = Content::find()->where(['type' => 'default.footer'])->cache(true, $dependency2)->one();

        $this->socialMedias = ArrayHelper::map(Setting::find()->where(new Expression('name like :startWith', [":startWith" => "website.social-medias%"]))->andWhere(['type' => SettingType::SYSTEM->value])->cache(true, $dependency3)->all(), 'name', 'value');

        $this->identity = ArrayHelper::map(Setting::find()->where(new Expression('name like :startWith', [":startWith" => "website.identity%"]))->andWhere(['type' => SettingType::SYSTEM->value])->cache(true, $dependency4)->all(), 'name', 'value');
    }

    public function run()
    {
        return $this->render('footer.twig', [
            'branches' => $this->branches,
            'socialMedias' => $this->socialMedias,
            'identity' => $this->identity,
            'footer' => $this->footer,
        ]);
    }
}
