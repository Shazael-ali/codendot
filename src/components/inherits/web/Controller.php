<?php

namespace app\components\inherits\web;

class Controller extends \yii\web\Controller
{
    public $layout = '@resources/views/layouts/base.twig';

    public function init()
    {
        parent::init();
    }

    // public function beforeAction($action)
    // {
    //     $tier = tier();
    //     if ($tier['view']) {
    //         $id = $this->id;
    //         $viewPath = $tier['view'];
    //         if (isGuest()) {
    //             $this->layout = "$viewPath/layouts/public.twig";
    //         } else {
    //             $this->layout = "$viewPath/layouts/main.twig";
    //         }
    //         $this->setViewPath("$viewPath/$id");
    //     }
    //     return parent::beforeAction($action);
    // }
}
