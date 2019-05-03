<?php

/* @var $this \yii\web\View */

/* @var $content string */

use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use frontend\assets\AppAsset;
use common\widgets\Alert;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="loader-init">
<?php $this->beginBody() ?>
<!--[if lt IE 10]>
<div class="outdaded-browser">
    <div class="chrome-frame">
        <div class="logo"></div>
        You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/" target="_blank">upgrade
        your browser</a> to improve your experience.
    </div>
    <style>#loader-wrapper {
        display: none !important;
    }</style>
</div>
<![endif]-->
<div id="loader-wrapper">
    <div id="loader">
        <div class="loader-blue"></div>
        <div class="loader-green"></div>
        <div class="loader-yellow"></div>
        <div class="loader-red"></div>
    </div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>
<div class="app-root">
    <header class="header-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <?= Html::a('', Yii::$app->homeUrl, ['class' => 'logo']) ?>
                </div>
                <div class="col-md-8"></div>
            </div>
        </div>
    </header>
    <?= $content ?>
</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
