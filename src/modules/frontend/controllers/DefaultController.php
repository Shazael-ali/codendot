<?php

namespace app\modules\frontend\controllers;

use app\components\inherits\web\Controller;
use app\models\Content;
use app\models\Seo;

class DefaultController extends Controller
{
    public function actionIndex()
    {
        return $this->render('home.twig', []);
    }

    public function actionProfile()
    {
        return $this->render('profile.twig');
    }

    public function actionContact()
    {
        return $this->render('contact.twig');
    }

    public function actionServices()
    {
        $default = Content::find()->where(['type' => 'default.services'])->one();
        $services = Content::find()->where(['type' => 'global-services'])->all();

        return $this->render('services.twig', [
            'default' => $default,
            'services' => $services
        ]);
    }

    public function actionService($slug)
    {
        $seo = Seo::find()->where(['slug' => $slug])->one();
        $target = $seo->target;
        $id = explode(':', $target)[1];
        $service = Content::find()->where(['id' => $id])->one();

        return $this->render('service.twig', [
            'service' => $service
        ]);
    }

    // public function beforeAction($action)
    // {
    //     if (in_array($action->id, ['login', 'logout'])) {
    //         $this->enableCsrfValidation = false;
    //     }
    //     return parent::beforeAction($action);
    // }

    // public function actionIndex()
    // {
    // if (isAuth()) {
    // return $this->redirect(['/frontend/panel/index']);
    // }
    // return $this->redirect(['login']);
    // }

    // public function actionLogin()
    // {
    //     if (isAuth()) {
    //         return $this->redirect(['/frontend/panel/index']);
    //     }

    //     if (isPost()) {
    //         $redirectUrl = login(['/frontend/panel/index']);
    //         if ($redirectUrl) {
    //             return $this->redirect($redirectUrl);
    //         }
    //         flash("error", "Login Failed!");
    //         return $this->redirect(['/frontend/default/login']);
    //     }
    //     return $this->render('login.twig');
    // }

    // public function actionLogout()
    // {
    //     logout();
    //     return $this->redirect(['/frontend/default/login']);
    // }
}
