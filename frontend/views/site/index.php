<?php

/* @var $this yii\web\View */

use frontend\widgets\Intro;
use frontend\widgets\Services;

$this->title = 'Codendot';

?>
<div class="page-home">
    <?php
    try{
        echo Intro::widget();
    }catch(Throwable $t){}
    try{
        echo Services::widget();
    }catch(Throwable $t){}
    ?>
    <div id="about-us">About</div>
    <div id="portfolio">Portfolio</div>
    <div id="team">Team</div>
</div>
