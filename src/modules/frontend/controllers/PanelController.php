<?php

namespace app\modules\frontend\controllers;

use app\components\SController;

class PanelController extends SController
{

    public function actionIndex()
    {
        return $this->render('home.twig');
    }

    public function actionProfile()
    {
        return $this->render('profile.twig');
    }

    public function actionShop()
    {
        return $this->render('shop.twig');
    }

    public function actionOrders()
    {
        return $this->render('orders.twig');
    }
}
