<?php

namespace app\modules\frontend\controllers;

use app\components\inherits\web\Controller;
use app\lib\Menu;

class DefaultController extends Controller
{
    public function actionIndex()
    {

        return $this->render('home.twig', [
            // 'projects' => $this->getProjects(),
            'images' => $this->getImages(),
            'testimonials' => $this->getTestimonials(),
        ]);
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
    public function getTestimonials()
    {
        return [
            [
                'clientName' => 'Fouad El Abd',
                'clientPosition' => 'President',
                'testimonial' => "One of the best companies we've worked with! 
The company has full understanding of the market and the website. They provide fast response, creativity, honesty and agility for affordable prices.",
                'companyLogo' => 'http://localhost/codendot/images/california-garden-logo.svg',
            ],
            [
                'clientName' => 'Fouad El Abd2',
                'clientPosition' => 'President',
                'testimonial' => "One of the best companies we've worked with! 
The company has full understanding of the market and the website. They provide fast response, creativity, honesty and agility for affordable prices.",
                'companyLogo' => 'http://localhost/codendot/images/california-garden-logo.svg',
            ], [
                'clientName' => 'Fouad El Abd3',
                'clientPosition' => 'President',
                'testimonial' => "One of the best companies we've worked with! 
The company has full understanding of the market and the website. They provide fast response, creativity, honesty and agility for affordable prices.",
                'companyLogo' => 'http://localhost/codendot/images/california-garden-logo.svg',
            ],

        ];
    }

    public function getImages()
    {
        return [
            ['image' => 'http://localhost/codendot/images/slide-1-img.jpg'],
            ['image' => 'http://localhost/codendot/images/slide-2-img.jpg'],
            ['image' => 'http://localhost/codendot/images/slide-3-img.jpg'],
            ['image' => 'http://localhost/codendot/images/slide-4-img.jpg'],
            ['image' => 'http://localhost/codendot/images/slide-5-img.jpg'],
        ];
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
