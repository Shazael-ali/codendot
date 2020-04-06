<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 4:40 PM
 *
 * @var $this View
 * @var $model ContactForm
 */

use common\components\JsonLd;
use frontend\models\ContactForm;
use frontend\widgets\Heading;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\captcha\Captcha;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

$maps = [];
?>
    <div class="contact-us" id="contact-us">
        <?php
        if ($this->context->useContainer){
        ?>
        <div class="container">
            <?php
            }
            ?>
            <?php
            if ($this->context->showFormTitle) {
                ?>
                <?= Heading::widget(['title' => 'GET IN TOUCH']) ?>
                <p class="note">
                    If you have business inquiries or other questions, please fill out the following form to contact us.
                    Thank
                    you.
                </p>
                <?php
            }
            ?>
            <?php $form = ActiveForm::begin(['id' => 'contact-form', 'action' => ['/site/contact']]); ?>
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
            <?= $form->field($model, 'verifyCode')->widget(Captcha::className(), [
                'template' => '<div class="row"><div class="col-xs-6 col-lg-9">{input}</div><div class="col-xs-6 col-lg-3">{image}</div></div>',
                'imageOptions' => [
                    'style' => 'position:relative;display:block;margin:0 auto;',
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
            <?php
            if ($this->context->useContainer){
            ?>
        </div>
    <?php
    }
    if ($this->context->showMap) {
        $branches = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category('cms.category.branches')->all();
        if (!empty($branches) && is_array($branches)) {
            ?>
            <div class="locations">
                <div class="container">
                    <?= Heading::widget(['title' => 'OUR LOCATIONS']) ?>
                </div>
                <div class="inner-locations">
                    <?php
                    $buttons = [];
                    $contents = [];
                    foreach ($branches as $branch) {
                        $latitude = $branch->attr('Latitude');
                        $longitude = $branch->attr('Longitude');
                        $address = $branch->attr('Address');
                        $phone = $branch->attr('Phone');
                        $mobile = $branch->attr('Mobile');
                        $email = $branch->attr('Email');
                        $maps[$branch->id] = [$latitude, $longitude];
                        ob_start();
                        ?>
                        <li class="branch-btn">
                            <a href="#<?= $branch->title ?>" data-id="<?= $branch->id ?>"><?= $branch->title ?></a>
                        </li>
                        <?php
                        $buttons[] = ob_get_clean();
                        ob_start();
                        ?>
                        <div class="slide slide-<?= $branch->id ?>">
                            <ul class="info">
                                <?php
                                if (trim($address)) {
                                    ?>
                                    <li>
                                        <span class="glyphicon glyphicon-map-marker"></span>
                                        <?= $address ?>
                                    </li>
                                    <?php
                                }
                                if (trim($email)) {
                                    ?>
                                    <li>
                                        <span class="glyphicon glyphicon-envelope"></span>
                                        <?= $email ?>
                                    </li>
                                    <?php
                                }
                                if (trim($phone)) {
                                    ?>
                                    <li>
                                        <span class="glyphicon glyphicon-earphone"></span>
                                        <?= $phone ?>
                                    </li>
                                    <?php
                                }
                                if (trim($mobile)) {
                                    ?>
                                    <li>
                                        <span class="glyphicon glyphicon-phone"></span>
                                        <?= $mobile ?>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                        <?php
                        $contents[] = ob_get_clean();
                    }
                    ?>
                    <ul class="buttons">
                        <?= implode('', $buttons) ?>
                    </ul>
                    <div class="slides">
                        <?= implode('', $contents) ?>
                    </div>
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe
                                class="embed-responsive-item map-frame"
                                frameborder="0"
                                scrolling="no"
                                marginheight="0"
                                marginwidth="0"
                        >
                        </iframe>
                    </div>
                </div>
            </div>
            <?php
        }
    }
    ?>
    </div>
<?php
if ($this->context->showMap) {
    $maps = Json::encode($maps);
    $ready = <<< JS
let locationPoints = {$maps};
$('.branch-btn > a').on('click', function(){
    if(!$(this).hasClass('active')){
        let id = $(this).data('id');
        $('.locations .slide.active').removeClass('active');
        $('.branch-btn > a.active').removeClass('active')
        $('.slide-'+id).addClass('active');
        $(this).addClass('active');
        let url = 'https://maps.google.com/maps?q='+locationPoints[id][0]+','+locationPoints[id][1]+'&hl=en&z=14&output=embed';
        $('.map-frame').attr('src',url);
    }
});
$('.branch-btn:first > a').trigger('click');
JS;

    $this->registerJs($ready);

    if (!empty($branches) && is_array($branches)) {
        Yii::$app->jsonld->block(function ($jsonld) use ($branches) {
            assert($jsonld instanceof JsonLd);
            $jsonld->type('Organization')
                ->add('name', 'Codendot')
                ->add('foundingDate', '2007')
                ->add('url', 'https://codendot.com')
                ->child('address', function ($jsonld) use ($branches) {
                    assert($jsonld instanceof JsonLd);
                    foreach ($branches as $branch) {
                        $jsonld->item(function ($jsonld) use ($branch) {
                            assert($jsonld instanceof JsonLd);
                            $address = $branch->attr('Address');
                            $phone = $branch->attr('Phone');
                            $mobile = $branch->attr('Mobile');
                            $email = $branch->attr('Email');
                            $jsonld->type('PostalAddress')
                                ->add('telephone', $phone ? $phone : $mobile)
                                ->add('email', $email)
                                ->add('description', $address);
                        });
                    }
                })->child('logo', function ($jsonld) {
                    assert($jsonld instanceof JsonLd);
                    $logo = Yii::$app->helper->getAssetUrl('@frontend/assets/dist/images/logo.png');
                    $jsonld->type('ImageObject')
                        ->add('contentUrl', $logo);
                });
        });
    }
}
