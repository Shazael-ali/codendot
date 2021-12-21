<?php

namespace backend\controllers;

use cnd\core\components\SController;
use Yii;

class IntroController extends SController
{
    public function actionIndex($target = 'desktop')
    {
        return $this->render('index', ['target' => $target]);
    }

    public function actionUpdate()
    {
        if (Yii::$app->request->isAjax && Yii::$app->request->isPost) {
            $json = Yii::$app->request->post('json');
            $target = Yii::$app->request->post('target');
            if ($json) {
                Yii::$app->intro->find('versions-'.$target.'/'.time())->content = Yii::$app->intro->find('intro-'.$target)->content;
                Yii::$app->intro->find('intro-'.$target)->content = $json;
            }

            return true;
        }

        return $this->redirect(['index']);
    }
}
