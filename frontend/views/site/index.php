<?php

/* @var $this yii\web\View */

use frontend\widgets\About;
use frontend\widgets\Intro;
use frontend\widgets\Services2;

$this->title = 'Codendot';

?>
<div class="page-home">
    <?php
    try{
        echo Intro::widget();
    }catch(Throwable $t){}
    try{
        echo About::widget();
    }catch(Throwable $t){}
    //try{
        echo Services2::widget();
    //}catch(Throwable $t){}
    ?>
    <div id="portfolio">Portfolio</div>
    <div id="team">Team</div>
</div>
