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

        $this->branches = Content::find()->where(['type' => 'branches'])->all();
        $this->footer = Content::find()->where(['type' => 'default.footer'])->one();

        $this->socialMedias = ArrayHelper::map(Setting::find()->where(new Expression('name like :startWith', [":startWith" => "website.social-medias%"]))->andWhere(['type' => SettingType::SYSTEM->value])->all(), 'name', 'value');

        $this->identity = ArrayHelper::map(Setting::find()->where(new Expression('name like :startWith', [":startWith" => "website.identity%"]))->andWhere(['type' => SettingType::SYSTEM->value])->all(), 'name', 'value');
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
