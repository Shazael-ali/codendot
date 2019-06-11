<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/11/2019
 * Time: 8:09 AM
 */

namespace frontend\widgets;


use yii\base\Widget;

class Team extends Widget
{
    public function run(){
        return $this->render('team');
    }
}