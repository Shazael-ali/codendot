<?php

namespace common\controllers;

use cnd\core\components\Controller;
use Yii;

class ConversationController extends Controller
{

    public function beforeAction($action)
    {
        Yii::$app->response->format = 'json';
        return parent::beforeAction($action);
    }

    public function actionAdd()
    {
        return [];
    }
}
