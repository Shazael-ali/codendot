<?php

/* @var $this yii\web\View */

use frontend\widgets\Intro;

$this->title = 'Codendot';

?>
<div class="page-home">
    <?php
    try{
        echo Intro::widget();
    }catch(Throwable $t){}
    ?>
    <div id="about-us">About</div>
    <div id="services">Services</div>
    <div id="portfolio">Portfolio</div>
    <div id="team">Team</div>
</div>
