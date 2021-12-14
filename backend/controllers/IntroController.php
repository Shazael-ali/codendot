<?php

namespace backend\controllers;

use cnd\core\components\SController;
use Yii;
use yii\helpers\Json;

class IntroController extends SController
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionUpdate()
    {
        if (Yii::$app->request->isAjax && Yii::$app->request->isPost) {
            $json = Yii::$app->request->post('json');
            if ($json) {
                Yii::$app->intro->find('versions/'.time())->content = Yii::$app->intro->find('intro')->content;
                Yii::$app->intro->find('intro')->content = $json;
            }
            return true;
        }
        return $this->redirect(['index']);
    }
}
