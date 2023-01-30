<?php

namespace app\modules\api\customer\controllers;

use yii\rest\Controller;

class DefaultController extends Controller
{
    public function actionLogin()
    {
        return preLogin('customer');
    }
}
