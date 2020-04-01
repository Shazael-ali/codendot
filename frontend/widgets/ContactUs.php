<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 4:40 PM
 */

namespace frontend\widgets;


use frontend\models\ContactForm;
use yii\base\Widget;

class ContactUs extends Widget
{
    public $showMap = true;
    public $showFormTitle = true;
    public $useContainer = true;

    public function run()
    {
        $model = new ContactForm();
        return $this->render('contact-us', ['model' => $model]);
    }
}