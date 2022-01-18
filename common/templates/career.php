<?php

use cnd\cms\models\activerecords\Content;
use yii\web\View;
use frontend\assets\BowerAsset;

assert($this instanceof View);
assert($content instanceof Content);

BowerAsset::register($this);

$this->params['bodyClass'] = 'header-overlap dark';

?>
<div class="career">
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
                <div class="col-md-8">
                    <div class="html">
                        <?= $content->html ?>
                    </div>
                </div>
                <div class="col-md-4"></div>
            </div>
        </div>
    </div>
</div>
