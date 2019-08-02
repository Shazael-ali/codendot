<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/1/2019
 * Time: 3:36 PM
 */

namespace frontend\widgets;


use yii\base\Widget;

class Aida extends Widget
{
    public function run(){
        return $this->render('aida');
    }
}