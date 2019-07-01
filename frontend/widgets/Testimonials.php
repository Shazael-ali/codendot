<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 11:09 AM
 */

namespace frontend\widgets;


use yii\base\Widget;

class Testimonials extends Widget
{
    public function run(){
        return $this->render('testimonials');
    }
}