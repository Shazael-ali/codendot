<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 4:40 PM
 */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\captcha\Captcha;

?>
<div class="contact-us">
    <div class="container">
        <h2 class="sub-title">GET IN TOUCH</h2>
        <p class="note">
            If you have business inquiries or other questions, please fill out the following form to contact us. Thank
            you.
        </p>
        <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>
        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'email') ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'subject') ?>
            </div>
        </div>
        <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>
        <?= $form->field($model, 'verifyCode')->widget(Captcha::className(), [
            'template' => '<div class="row"><div class="col-lg-3">{image}</div><div class="col-lg-9">{input}</div></div>',
        ]) ?>
        <div class="form-group">
            <div class="text-center">
                <?= Html::submitButton('Send', ['class' => 'btn btn-primary', 'name' => 'contact-button']) ?>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
    <div class="locations">
        <div class="container">
            <h2 class="sub-title">OUR LOCATION</h2>
        </div>
    </div>
</div>
