<?php

/**
 * Created by NetBeans.
 * Project  : LOPT
 * Author   : Jawdat Sobh <jawdat@codendot.com> <jawdat.sobh@gmail.com>
 * Company  : Code&Dot <http://www.codendot.com>
 * Date     : May 7, 2018
 * Time     : 11:10:49 AM
 * File     : form.php
 * Encoding : UTF-8
 *
 * default
 */
$this->title = ucfirst(Yii::$app->controller->id) . ' Form';

use cnd\form\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin(['id' => Yii::$app->controller->id . '-form']);
?>
<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default">
            <div class="panel-heading"><?= ucfirst(Yii::$app->controller->id) . ' Form' ?></div>
            <div class="panel-body">
                <?= $form->field($model, 'id')->hiddenInput()->label(false) ?>
                <?= $form->field($model, 'code')->textInput() ?>
                <?= $form->field($model, 'name')->textInput() ?>
                <?= $form->field($model, 'title')->textInput() ?>
                <?= $form->field($model, 'description')->textarea() ?>
                <?= $form->field($model, 'keywords')->textarea() ?>
            </div>
            <div class="panel-footer text-center">
                <div class="form-group">
                    <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>
