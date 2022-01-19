<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\captcha\Captcha;

$maps = [];
?>
<div class="career-form email-form">
    <?php
    $form = ActiveForm::begin([
        'id' => 'form-of-career',
        'action' => ['/site/career'],
        'options' => ['enctype' => 'multipart/form-data']
    ]);
    echo $form->field($model, 'careerId')->hiddenInput()->label(false);
    echo $form->field($model, 'careerTitle')->hiddenInput()->label(false);
    ?>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'name')->textInput(['placeholder' => $model->getAttributeLabel('name') . '*']) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'email')->textInput(['placeholder' => $model->getAttributeLabel('email') . '*']) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'phone')->textInput(['placeholder' => $model->getAttributeLabel('phone') . '*']) ?>
        </div>
    </div>
    <?= $form->field($model, 'body')->textarea(['placeholder' => $model->getAttributeLabel('body') . '*']) ?>
    <?php
    $cvLabel = $model->getAttributeLabel('cv');
    ?>
    <?= $form->field($model, 'cv', [
        'template' => <<< HTML
        <label class="file-input-wrapper" data-placeholder="{$cvLabel}*">
            {input}<span class="icon mdi mdi-attachment"></span>
        </label>
        {error}{hint}
        HTML,
    ])->fileInput(['accept' => '.pdf'])->label(false) ?>
    <?= $form->field($model, 'linkedin')->textInput(['placeholder' => $model->getAttributeLabel('linkedin') . '*']) ?>
    <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
        'template' => '<div class="row"><div class="col-xs-6 col-lg-9">{input}</div><div class="col-xs-6 col-lg-3">{image}</div></div>',
        'imageOptions' => [
            'style' => 'position:relative;display:block;margin:0 auto;',
            'alt' => 'Verification Code',
            'width' => '120',
            'height' => '50',
        ],
        'captchaAction' => '/site/captcha',
        'options' => [
            'placeholder' => 'Captcha*',
        ],
    ]) ?>
    <div class="form-group btn-area">
        <div class="text-left">
            <?= Html::submitButton('Send', ['class' => 'btn btn-primary', 'name' => 'contact-button']) ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
<?php
