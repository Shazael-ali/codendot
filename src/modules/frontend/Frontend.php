<?php

namespace app\modules\frontend;

use yii\base\Module;

class Frontend extends Module
{
    public $controllerNamespace = 'app\modules\frontend\controllers';

    public function init()
    {
        parent::init();
        $this->on('beforeAction', function ($event) {
            coverage();
            controller()->layout = '@resources/modules/frontend/layouts/main.twig';
            // if (isAuth()) {
            //     controller()->layout = '@resources/modules/frontend/layouts/main.twig';
            // }
            $this->viewPath = '@resources/modules/frontend/';
        });

        \Yii::configure(session(), [
            'name' => '_session-' . env('APP_ID', 'app') . '-frontend',
        ]);
        \Yii::configure(user(), [
            'identityCookie' => [
                'name' => '_identity-' . env('APP_ID', 'app') . '-frontend', 'httpOnly' => true
            ],
        ]);
    }
}
