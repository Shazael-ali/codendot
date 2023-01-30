<?php

namespace app\modules\admin;

use yii\base\Module;

class Admin extends Module
{
    public $controllerNamespace = 'app\modules\admin\controllers';

    public function init()
    {
        parent::init();
        $this->on('beforeAction', function ($event) {
            controller()->layout = '@resources/modules/admin/layouts/public.twig';
            if (isAuth()) {
                controller()->layout = '@resources/modules/admin/layouts/main.twig';
            }
            $this->viewPath = '@resources/modules/admin/';
        });

        \Yii::configure(session(), [
            'name' => '_session-' . env('APP_ID', 'app') . '-admin',
        ]);
        \Yii::configure(user(), [
            'identityCookie' => [
                'name' => '_identity-' . env('APP_ID', 'app') . '-admin', 'httpOnly' => true
            ],
        ]);
    }
}
