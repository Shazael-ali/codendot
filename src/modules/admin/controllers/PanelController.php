<?php

namespace app\modules\admin\controllers;

use app\components\SController;

class PanelController extends SController
{

    public function actionIndex()
    {
        return $this->render('dashboard.twig');
    }

    public function actionSettings()
    {
        return $this->render('settings.twig');
    }

    public function actionProfile()
    {
        return $this->render('profile.twig');
    }

    public function actionContents($type)
    {
        return $this->render('contents.twig', ['type' => $type]);
    }

    public function actionSeo()
    {
        return $this->render('seo.twig');
    }

    public function actionCustomers()
    {
        return $this->render('customers.twig');
    }

    public function actionAdmins()
    {
        return $this->render('admins.twig');
    }
}
