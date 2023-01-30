<?php

namespace app\modules\api\admin\controllers;

use yii\rest\Controller;

class DefaultController extends Controller
{
    public function actionLogin()
    {
        return preLogin('admin');
    }
}
