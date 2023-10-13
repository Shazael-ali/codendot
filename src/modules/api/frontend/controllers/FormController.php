<?php

namespace app\modules\api\frontend\controllers;

use app\components\inherits\rest\Controller;

class FormController extends Controller
{
    public function actionForm()
    {
        $data = post('data');
        $subject = post('subject');
        sendEmail(['yahya.alomar8@gmail.com'=>'yahya','info@codendot.com' => 'Codendot','yahya.a@codendot.com' => 'Yahya Al Omar'], $subject, 'contact-form', ['data' => $data]);
        return 'Done';
        // return $data;
        // $data = post('data');
        // $email = 'info@codendot.com';
        // $subject = '';
        // return app()->mailer->compose('contact/html', ['contactForm' => $form])
        //     ->setFrom('from@domain.com')
        //     ->setTo($email)
        //     ->setSubject($form->subject)
        //     ->send();
    }

    // public function actionTest()
    // {
    //     sendEmail(['yahya.a@codendot.com' => 'Yahya Al Omar'], 'test', 'test', []);
    //     return null;
    // }
}
