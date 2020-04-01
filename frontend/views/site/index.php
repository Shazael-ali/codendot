<?php

/* @var $this yii\web\View */

use cnd\admin\models\activerecords\Setting;
use frontend\widgets\About;
use frontend\widgets\Clients;
use frontend\widgets\ContactUs;
use frontend\widgets\FacebookFeeds;
use frontend\widgets\Heading;
use frontend\widgets\Intro;
use frontend\widgets\Portfolio;
use frontend\widgets\Projects;
use frontend\widgets\Services;
use frontend\widgets\Team;
use frontend\widgets\TeamParallax;
use frontend\widgets\Testimonials;
use frontend\widgets\WorkProcess;
use yii\helpers\Html;

$this->title = Setting::get('home.title', 'website development Lebanon,mobile apps,applications,ecommerce,chatbot');
$this->registerMetaTag([
    'name' => 'title',
    'content' => Setting::get('seo.title', 'website development Lebanon,mobile apps,applications,ecommerce,chatbot')
]);
$this->registerMetaTag([
    'name' => 'description',
    'content' => Setting::get('seo.description', 'Codendot is a web design company located in Lebanon provides ecommerce solutions, website development, customized web solutions, mobile applications, mobile apps, SEO and hosting services')
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => Setting::get('seo.keywords', 'web development,mobile apps,ecommerce,mobile app ecommerce,SEO,customized web solutions,hosting,mobile applications,chatbot,graphic design,Lebanon,beirut,uae,dubai,ksa,riyadh')
]);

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
                    'title' => 'Codendot Products',
                    'categoryId' => 'cms.category.products',
                ]);
            } catch (Throwable $t) {
            }
            ?>
        </div>
        <?php
        try {
            echo Team::widget();
        } catch (Throwable $t) {
        }
        try {
            echo Testimonials::widget();
        } catch (Throwable $t) {
        }
        try {
            echo Clients::widget();
        } catch (Throwable $t) {
        }
        ?>
        <div class="contact-section main-section" id="contact">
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
            <div class="container form-container">
                <div class="row">
                    <div class="col-md-2">
                        <?= Heading::widget(['title' => 'WE LOVE TO HEAR FROM YOU', 'before' => 'Share your throughts']) ?>
                    </div>
                    <div class="col-md-10 form">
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
let scrollDirection = 'down';
let previousScroll = 0;
$(window).scroll(function () {
    let weight = $(window).scrollTop();
    if (weight > previousScroll){
       scrollDirection = 'down';
   } else {
      scrollDirection = 'up';
   }
    if(!viaLink){
        if(weight > 0 && weight < $(window).height() && scrollDirection === 'down'){
            if(!scrollActivated){
                scrollActivated = true;
                scrollTo('#about-us', $('#about-us'));
            }
        }
    }
    previousScroll = weight;
    $('.main-section').each(function () {
        if(weight >= $(this).offset().top && weight <= $(this).offset().top + $(this).outerHeight()){
            goTo(window.location.href, $(this).attr('id'));
        }
    }).hover(function(){
        prevUrl = window.location.href;
        goTo(window.location.href, $(this).attr('id'));
    }, function(){
        goTo(window.location.href);
    }).mousemove(function(){
        if(prevUrl !== window.location.href){
            prevUrl = window.location.href;
            goTo(window.location.href, $(this).attr('id'));
        }
    })
});
let prevUrl = window.location.href;
let goTo = (url, id = null) => {
    if(id){
        url = url.replace(/(#.*)/g, '') + '#' + id;
    }
    window.history.pushState({}, $('title').text(), url);
}

scrollTo(document.location.href);
JS;
$this->registerJs($ready);

