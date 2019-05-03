<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 4:38 PM
 */

namespace frontend\widgets;


use yii\base\Widget;

class Services extends Widget
{
    public function run(){
        return $this->render('services');
    }
}