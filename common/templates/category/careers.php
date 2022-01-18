<?php

use cnd\cms\models\activerecords\Category;
use yii\helpers\Html;
use yii\web\View;
use frontend\widgets\Heading;
use frontend\widgets\ContactUs;

assert($this instanceof View);
assert($category instanceof Category);

$this->params['bodyClass'] = 'header-overlap dark';

?>
<div class="careers">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="inner">
                    <div class="name"><?= $category->name ?></div>
                    <ul class="items">
                        <?php
                        foreach ($models as $model) {
                        ?>
                            <li>
                                <div class="title"><?= $model->title ?></div>
                                <?= $model->url('Apply') ?>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="image">
                    <div class="seat"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="contact-section main-section" id="contact">
    <div class="container form-container">
        <div class="row">
            <div class="col-md-<?= Yii::$app->mobileDetect->isTablet() ? '4' : '3' ?>">
                <?= Heading::widget(['title' => 'WE Would LOVE TO HEAR FROM YOU', 'before' => 'Share your thoughts']) ?>
            </div>
            <div class="col-md-<?= Yii::$app->mobileDetect->isTablet() ? '8' : '9' ?> form">
                <?php
                try {
                    echo ContactUs::widget([
                        'showMap' => false,
                        'showFormTitle' => false,
                        'useContainer' => false,
                    ]);
                } catch (Throwable $t) {
                }
                ?>
            </div>
        </div>
    </div>
</div>
