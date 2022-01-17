<?php

/* @var $this yii\web\View */

use frontend\widgets\About;
use frontend\widgets\Clients;
use frontend\widgets\ContactUs;
use frontend\widgets\Heading;
use frontend\widgets\Intro;
use frontend\widgets\Projects;
use frontend\widgets\Services;
use frontend\widgets\TeamPhoto;
use frontend\widgets\Testimonials;
use yii\helpers\Html;

$this->title = 'website development Lebanon,mobile apps,applications,ecommerce,chatbot';

$this->params['bodyClass'] = 'header-overlap';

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
        echo Services::widget();
    } catch (Throwable $t) {
    }
    ?>
    <div id="portfolio" class="main-section">
        <?php
        try {
            echo Projects::widget([
                'title' => 'Featured Projects',
                'categoryId' => 'cms.category.projects',
            ]);
        } catch (Throwable $t) {
        }
        try {
            echo Projects::widget([
                'title' => 'Case Studies',
                'categoryId' => 'cms.category.products',
                'isProducts' => true,
            ]);
        } catch (Throwable $t) {
        }
        ?>
    </div>
    <?php
    try {
        echo Testimonials::widget();
    } catch (Throwable $t) {
    }
    try {
        echo Clients::widget();
    } catch (Throwable $t) {
    }
    try {
        echo TeamPhoto::widget();
    } catch (Throwable $t) {
    }
    ?>
    <div class="contact-section main-section" id="contact">
        <?php
        /*
        ?>
        <div class="more-contacts">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 work-with-us">
                        <?= Heading::widget([
                            'title' => 'WANT TO WORK WITH US?',
                            'before' => 'Get in touch',
                            'dark' => true,
                        ]) ?>
                        <?= Html::a('Contact Us', ['site/work-with-us'], ['class' => 'go-link']) ?>
                    </div>
                    <div class="col-md-6 join-our-team">
                        <?= Heading::widget([
                            'title' => 'WANT TO JOIN OUR TEAM?',
                            'before' => 'Get hired',
                            'dark' => true,
                        ]) ?>
                        <?= Html::a('Send Resume', ['site/join-our-team'], ['class' => 'go-link']) ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        */
        Yii::$app->mobileDetect->isTablet()
        ?>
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
</div>
<?php

$ready = <<< JS
let viaLink = false;
let scrollActivated = false;
$('.footer-wrapper .logo').on('click', function(e){
    e.preventDefault();
    viaLink = true;
    $("html, body").animate({ scrollTop: 0 }, 1000, () => {
        viaLink = false;
    });
});
$('.scroll-link').on('click', function(e){
    e.preventDefault();
    viaLink = true;
    scrollTo($(this).attr('href'), $(this));
});
let scrollTo = function(url, el = null){
    let index = url.indexOf('#');
    let hash = "";
    if(index >= 0){
        hash = url.substring(index);
    }
    if($(hash).length > 0){
        if(!el){
            el = $('.navbar-nav a[href*="'+hash+'"]');
        }
        let y = $(hash).offset().top;
        if(y === $('.header-wrapper').outerHeight()){
            y = 0;
        }
        $("html, body").animate({ scrollTop: y }, 1000, () => {
            viaLink = false;
            scrollActivated = false;
        });
        $('.navbar-nav .active').removeClass('active');
        el.parent().addClass('active');
        window.history.pushState({}, $('title').text(), url);
    }
};
setTimeout(() => {
    scrollTo(document.location.href);
}, 500);
JS;
$this->registerJs($ready);
