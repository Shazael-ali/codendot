<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/28/2019
 * Time: 10:27 AM
 */

namespace frontend\widgets;


use yii\base\Widget;

class TeamParallax extends Widget
{
    public function run(){
        return $this->render('team-parallax');
    }
}