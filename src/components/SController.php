<?php

namespace app\components;

use app\components\inherits\web\Controller;

class SController extends Controller
{
    public function beforeAction($action)
    {
        if (isGuest()) {

            $tier = tier();
            if ($tier['view']) {
                $id = $tier['id'];
                $this->redirect([match ($id) {
                    'frontend' => '/frontend/default/index',
                    'admin' => '/admin/default/login',
                }]);
                return false;
            }
        }

        return parent::beforeAction($action);
    }
}
