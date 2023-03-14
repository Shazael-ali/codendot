<?php

namespace app\modules\api\admin\controllers;

use app\components\inherits\rest\ActiveController;
use app\models\Seo;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;

class SeoController extends ActiveController
{
    public $modelClass = Seo::class;

    public function actions()
    {
        $actions = parent::actions();
        $actions['index']['dataFilter'] = [
            'class' => ActiveDataFilter::class,
            'searchModel' => function () {
                $fields = (new $this->modelClass())->attributes;
                return (new DynamicModel($fields))
                    ->addRule(['id'], 'safe')
                    ->addRule(['target', 'type'], 'trim')
                    ->addRule(['target', 'type'], 'string');
            },
        ];

        return $actions;
    }
}
