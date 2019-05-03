<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 3:44 PM
 */

namespace frontend\widgets;


use yii\base\Widget;

class Intro extends Widget
{
    public function run(){
        return $this->render('intro');
    }
}