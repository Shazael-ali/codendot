<?php

namespace app\modules\frontend\controllers;

use app\components\inherits\web\Controller;
use app\enums\ContentStatus;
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
        $default = Content::find()->where(['type' => 'default.services', 'status' => ContentStatus::ACTIVE->value])->one();
        $services = Content::find()->where(['type' => 'global-services', 'status' => ContentStatus::ACTIVE->value])->all();

        return $this->render('services.twig', [
            'default' => $default,
            'services' => $services
        ]);
    }

    public function actionContent($slug)
    {
        $seo = Seo::find()->where(['slug' => $slug])->one();
        $target = $seo->target;
        $id = explode(':', $target)[1];
        $content = Content::find()->where(['id' => $id, 'status' => ContentStatus::ACTIVE->value])->one();

        return $this->render('content.twig', [
            'content' => $content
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
