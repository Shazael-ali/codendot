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

    // public function getProjects()
    // {
    //     $data =  ;
    //     var_dump($data);
    // $projects = [];
    // foreach ($data as $project) {
    //     $projects[] = $project->attrs;
    // }
    // return $projects;
    // return [
    //     [
    //         'logo' => 'http://localhost/codendot/images/pepsi-jomaih-logo.svg',
    //         'bgImage' => 'http://localhost/codendot/images/pepsi-lap.png',
    //         'description' => 'This wonderful concept worth a beautiful app! Zakey was custom made using Frame Work 7 for a beautiful user experience ',
    //         'technologies' => ['UX', 'UI', 'Magento', 'eCommerce'],
    //         'accentColor' => '#004f8f'
    //     ],
    //     [
    //         'logo' => 'http://localhost/codendot/images/ole-logo.svg',
    //         'bgImage' => 'http://localhost/codendot/images/ole-lap.png',
    //         'description' => 'A great website done with Magento for an Egyptian brandthat produces superfood  ',
    //         'technologies' => ['UX', 'UI', 'Magento', 'eCommerce'],
    //         'accentColor' => '#4c815e'
    //     ],
    //     [
    //         'logo' => 'http://localhost/codendot/images/hozmall-logo.svg',
    //         'bgImage' => 'http://localhost/codendot/images/hoz-phone.png',
    //         'description' => 'Hoz Mall Mobile app and website eCommerce solution has been accomplished successfully using customized solution',
    //         'technologies' => ['UX', 'UI', 'Customized', 'eCommerce'],
    //         'accentColor' => '#bd2b29'
    //     ],
    //     [
    //         'logo' => 'http://localhost/codendot/images/knd-logo.svg',
    //         'bgImage' => 'http://localhost/codendot/images/knd-lap.png',
    //         'description' => 'Beautifully designed website with a strong SEO and a wonderful back end for an easy data entry',
    //         'technologies' => ['UX', 'UI', 'Wordpress'],
    //         'accentColor' => '#4e9ac3'
    //     ],
    //     [
    //         'logo' => 'http://localhost/codendot/images/zakey-logo.svg',
    //         'bgImage' => 'http://localhost/codendot/images/zakey-phone.png',
    //         'description' => 'This wonderful concept worth a beautiful app! Zakey was custom made using Frame Work 7 for a beautiful user experience ',
    //         'technologies' => ['UX', 'UI', 'Customized', 'eCommerce'],
    //         'accentColor' => '#49912c'
    //     ],
    //     [
    //         'logo' => 'http://localhost/codendot/images/cedarroots-logo.svg',
    //         'bgImage' => 'http://localhost/codendot/images/cedarroots-lap.png',
    //         'description' => 'This wonderful concept worth a beautiful app! Zakey was custom made using Frame Work 7 for a beautiful user experience ',
    //         'technologies' => ['UX', 'UI', 'Customized', 'eCommerce'],
    //         'accentColor' => '#b73531'
    //     ],
    // ];
    // }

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
