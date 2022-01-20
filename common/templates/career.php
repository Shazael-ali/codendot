<?php

use cnd\cms\models\activerecords\Content;
use yii\web\View;
use frontend\assets\BowerAsset;
use frontend\widgets\CareerForm;
use frontend\widgets\Heading;
use yii\helpers\Url;

assert($this instanceof View);
assert($content instanceof Content);

BowerAsset::register($this);

$this->params['bodyClass'] = 'header-overlap dark';

?>
<article class="career">
    <div class="blue-heading">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="title"><?= $content->title ?></h1>
                </div>
                <div class="col-md-6">
                    <div class="image">
                        <div class="laptop"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="html">
                        <?= $content->html ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="list">
                        <?php
                        $openTill = $content->attr('OpenTill');
                        if ($openTill) {
                        ?>
                            <dl class="item">
                                <dt class="name">Open Till</dt>
                                <dd class="value"><?= date('d . M . Y', strtotime($openTill)) ?></dd>
                            </dl>
                        <?php
                        }
                        $jobType = $content->attr('JobType');
                        if ($jobType) {
                        ?>
                            <dl class="item">
                                <dt class="name">Job Type</dt>
                                <dd class="value"><?= $jobType ?></dd>
                            </dl>
                        <?php
                        }
                        $location = $content->attr('Location');
                        if ($location) {
                        ?>
                            <dl class="item">
                                <dt class="name">Location</dt>
                                <dd class="value"><?= $location ?></dd>
                            </dl>
                        <?php
                        }
                        ?>
                        <dl class="item button">
                            <dt class="name">Think you’re a good candidate for this position?</dt>
                            <dd class="value">
                                <a href="<?= Url::current(['#' => 'career-form']) ?>">Apply Now</a>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="career-section main-section" id="career-form">
        <div class="container form-container">
            <div class="row">
                <div class="col-md-<?= Yii::$app->mobileDetect->isTablet() ? '4' : '3' ?>">
                    <?= Heading::widget(['title' => 'APPLY FOR THE POSITION NOW', 'before' => 'Join Our Team']) ?>
                </div>
                <div class="col-md-<?= Yii::$app->mobileDetect->isTablet() ? '8' : '9' ?> form">
                    <?php
                    //try {
                    echo CareerForm::widget([
                        'model' => $content,
                    ]);
                    //} catch (Throwable $t) {
                    //}
                    ?>
                </div>
            </div>
        </div>
    </div>
</article>
