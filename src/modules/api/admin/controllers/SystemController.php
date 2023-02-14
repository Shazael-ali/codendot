<?php

namespace app\modules\api\admin\controllers;

use app\components\inherits\rest\ActiveController;
use app\enums\SettingType;
use app\models\Setting;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;
use yii\db\Expression;

class SystemController extends ActiveController
{
    public $modelClass = Setting::class;

    public function actions()
    {
        $actions = parent::actions();
        $actions['index']['dataFilter'] = [
            'class' => ActiveDataFilter::class,
            'searchModel' => function () {
                $fields = (new $this->modelClass())->attributes;
                return (new DynamicModel($fields))
                    ->addRule(['id'], 'safe')
                    ->addRule(['name', 'type'], 'trim')
                    ->addRule(['name', 'type'], 'string');
            },
        ];

        return $actions;
    }

    public function actionSystems()
    {
        $startWith = get('startWith');
        return Setting::find()->where(new Expression('name like :startWith', [":startWith" => "$startWith%"]))->andWhere(['type' => SettingType::SYSTEM->value])->all();
    }
}
