<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/10/2019
 * Time: 9:57 AM
 */

namespace frontend\widgets;


use yii\base\Widget;

class About extends Widget
{
    public function run(){
        return $this->render('about');
    }
}