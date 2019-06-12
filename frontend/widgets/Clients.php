<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/12/2019
 * Time: 1:51 PM
 */

namespace frontend\widgets;


use yii\base\Widget;

class Clients extends Widget
{
    public function run(){
        return $this->render('clients');
    }
}