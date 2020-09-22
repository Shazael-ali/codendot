<?php

namespace backend\controllers;

use cnd\core\components\SController;
use common\models\Seo;
use Yii;

class SeoController extends SController
{
    public function actionIndex()
    {
        $dataLocator = \cnd\grid\DataLocator::create(Seo::class, [
            'orderBy' => 'id ASC',
        ]);
        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('index', ['dataLocator' => $dataLocator]);
        }
        return $this->render('index', ['dataLocator' => $dataLocator]);
    }

    public function actionManage()
    {
        if (Yii::$app->request->get('id')) {
            $model = Seo::find()->where(['id' => Yii::$app->request->get('id')])->one();
        } else {
            $model = new Seo();
        }
        if ($model === null) {
            throw new \yii\web\HttpException(404, 'The requested Item could not be found.');
        } else {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', ucfirst($this->id) . ' saved successfully');
                } else {
                    Yii::$app->session->setFlash('error', ucfirst($this->id) . ' not saved');
                }
                if ($model->isNewRecord) {
                    return $this->redirect(['seo']);
                }
                return $this->redirect(['index']);
            }
            return $this->render('form', ['model' => $model]);
        }
    }

    public function actionDelete()
    {
        $model = Seo::find()->where(['id' => Yii::$app->request->get('id')])->one();
        if ($model !== null) {
            if ($model->delete()) {
                Yii::$app->session->setFlash('success', ucfirst($this->id) . ' deleted successfully');
            } else {
                Yii::$app->session->setFlash('error', ucfirst($this->id) . ' not deleted');
            }
        } else {
            Yii::$app->session->setFlash('error', ucfirst($this->id) . ' not found');
        }
        return $this->redirect(['seo']);
    }
}
