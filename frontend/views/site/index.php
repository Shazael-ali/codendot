<?php

/* @var $this yii\web\View */

use frontend\widgets\About;
use frontend\widgets\Clients;
use frontend\widgets\FacebookFeeds;
use frontend\widgets\Intro;
use frontend\widgets\Portfolio;
use frontend\widgets\Services2;
use frontend\widgets\TeamParallax;
use frontend\widgets\WorkProcess;

$this->title = 'Codendot';

?>
<div class="page-home">
    <?php
    try {
        echo Intro::widget();
    } catch (Throwable $t) {
    }
    try {
        echo About::widget();
    } catch (Throwable $t) {
    }
    try {
        echo Services2::widget();
    } catch (Throwable $t) {
    }
    try {
        echo WorkProcess::widget();
    } catch (Throwable $t) {
    }
    try {
        echo Portfolio::widget();
    } catch (Throwable $t) {
    }
    try {
        echo Clients::widget();
    } catch (Throwable $t) {
    }
    try {
        echo TeamParallax::widget();
    } catch (Throwable $t) {
    }
    try {
        echo FacebookFeeds::widget();
    } catch (Throwable $t) {
    }
    ?>
</div>
