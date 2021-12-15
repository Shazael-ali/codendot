<?php

namespace frontend\widgets;


use yii\base\Widget;

class Tawk extends Widget
{
    public function run(){
        return $this->render('tawk');
    }
}