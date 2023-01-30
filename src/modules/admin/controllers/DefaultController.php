<?php

namespace app\modules\admin\controllers;

use app\components\inherits\web\Controller;

class DefaultController extends Controller
{
    public function beforeAction($action)
    {
        if (in_array($action->id, ['login', 'logout'])) {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (isAuth()) {
            return $this->redirect(['/admin/panel/index']);
        }
        return $this->redirect(['login']);
    }

    public function actionLogin()
    {
        if (isAuth()) {
            return $this->redirect(['/admin/panel/index']);
        }

        if (isPost()) {
            $redirectUrl = login(['/admin/panel/index']);
            if ($redirectUrl) {
                return $this->redirect($redirectUrl);
            }
            flash("error", "Login Failed!");
            return $this->redirect(['/admin/default/login']);
        }
        return $this->render('login.twig');
    }

    public function actionLogout()
    {
        logout();
        return $this->redirect(['/admin/default/login']);
    }
}
