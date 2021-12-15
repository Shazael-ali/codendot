<?php

/* @var $this \yii\web\View */

/* @var $content string */

use cnd\admin\models\activerecords\Setting;
use common\components\JsonLd;
use frontend\widgets\Tawk;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use frontend\assets\AppAsset;
use frontend\assets\FontAwesomeAsset;
use yii\helpers\Url;
use yii\web\Response;
use yii\web\View;

AppAsset::register($this);
FontAwesomeAsset::register($this);

$tawk = null;
try {
    $tawk = Tawk::widget();
} catch (Throwable $t) {
}

Yii::$app->response->on(Response::EVENT_BEFORE_SEND, function ($event) use ($content) {
    $response = $event->sender;
    if (YII_ENV === 'prod') {
        $response->data = str_replace('http://', 'https://', $response->data);
    }
});


$linkedin = Setting::get('social.url.linkedin', '#');
$facebook = Setting::get('social.url.facebook', '#');
$instagram = Setting::get('social.url.instagram', '#');
$twitter = Setting::get('social.url.twitter', '#');

$branches = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category('cms.category.branches')->all();
if (!empty($branches) && is_array($branches)) {
    Yii::$app->jsonld->block(function ($jsonld) use ($branches, $linkedin, $facebook, $instagram, $twitter) {
        assert($jsonld instanceof JsonLd);
        $jsonld->type('Organization')
            ->add('name', 'Codendot')
            ->add('foundingDate', '2007')
            ->add('url', 'https://codendot.com')
            ->add('sameAs', [$linkedin, $facebook, $instagram, $twitter])
            ->child('address', function ($jsonld) use ($branches) {
                assert($jsonld instanceof JsonLd);
                foreach ($branches as $branch) {
                    $jsonld->item(function ($jsonld) use ($branch) {
                        assert($jsonld instanceof JsonLd);
                        $address = $branch->attr('Address');
                        $phone = $branch->attr('Phone');
                        $mobile = $branch->attr('Mobile');
                        $email = strrev($branch->attr('Email'));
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


Yii::$app->response->on(Response::EVENT_BEFORE_SEND, function ($event) use ($content) {
    $response = $event->sender;
    if (YII_ENV === 'prod') {
        $response->data = str_replace('http://', 'https://', $response->data);
    }
});

Yii::$app->view->on(View::EVENT_BEGIN_BODY, function ($event) {
    $googleAnalyticsId = Setting::get('google.analytics.id', 'UA-52583156-1');
    ob_start(); ?>
<script defer="defer">
    (function(i, s, o, g, r, a, m) {
        i['GoogleAnalyticsObject'] = r;
        i[r] = i[r] || function() {
            (i[r].q = i[r].q || []).push(arguments)
        }, i[r].l = 1 * new Date();
        a = s.createElement(o),
            m = s.getElementsByTagName(o)[0];
        a.async = 1;
        a.src = g;
        m.parentNode.insertBefore(a, m)
    })(window, document, 'script', '//www.google-analytics.com/analytics.js', 'ga');

    ga('create', '<?= $googleAnalyticsId ?>', 'auto');
    ga('send', 'pageview');
</script>
<?php
    echo ob_get_clean();
});

$menuItems = [
    ['label' => Yii::t('app', 'Home'), 'url' => Yii::$app->homeUrl, 'linkOptions' => ['class' => 'scroll-link']],
    ['label' => Yii::t('app', 'About'), 'url' => Yii::$app->homeUrl . '#about-us', 'linkOptions' => ['class' => 'scroll-link']],
    ['label' => Yii::t('app', 'Services'), 'url' => Yii::$app->homeUrl . '#services', 'linkOptions' => ['class' => 'scroll-link']],
    ['label' => Yii::t('app', 'Portfolio'), 'url' => Yii::$app->homeUrl . '#portfolio', 'linkOptions' => ['class' => 'scroll-link']],
    ['label' => Yii::t('app', 'Team'), 'url' => Yii::$app->homeUrl . '#team-parallax', 'linkOptions' => ['class' => 'scroll-link']],
    ['label' => Yii::t('app', 'Contact'), 'url' => ['/site/contact']],
];

$favPath = Url::base(true) . '/favicon';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta http-equiv="x-dns-prefetch-control" content="on" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="canonical" href="<?= Url::canonical() ?>">
        <link rel="apple-touch-icon" sizes="180x180"
            href="<?= $favPath ?>/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32"
            href="<?= $favPath ?>/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="194x194"
            href="<?= $favPath ?>/favicon-194x194.png">
        <link rel="icon" type="image/png" sizes="192x192"
            href="<?= $favPath ?>/android-chrome-192x192.png">
        <link rel="icon" type="image/png" sizes="16x16"
            href="<?= $favPath ?>/favicon-16x16.png">
        <link rel="manifest" href="<?= $favPath ?>/site.webmanifest">
        <link rel="mask-icon"
            href="<?= $favPath ?>/safari-pinned-tab.svg"
            color="#008ecd">
        <meta name="apple-mobile-web-app-title" content="Codendot">
        <meta name="application-name" content="Codendot">
        <meta name="msapplication-TileColor" content="#2d89ef">
        <meta name="msapplication-TileImage"
            content="<?= $favPath ?>/mstile-144x144.png">
        <meta name="theme-color" content="#2d89ef">
        <meta name="author" content="Codendot (https://www.codendot.com)">
        <!--<meta name="robots" content="index, follow">-->

        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?>
        </title>
        <?php $this->head() ?>
        <?= Yii::$app->jsonld->render() ?>
    </head>

    <body
        class="loader-init <?= Yii::$app->mobileDetect->isMobile() ? 'mobile' : '' ?> page-<?= str_replace('/', '-', Yii::$app->controller->action->uniqueId) ?>">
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
        <main class="app-root" itemscope itemtype="https://schema.org/WebPage">
            <button type="button" class="mdi mdi-menu drawer-btn"></button>
            <header class="header-wrapper">
                <div class="container">
                    <div class="row">
                        <div class="col-md-3">
                            <?= Html::a('', Yii::$app->homeUrl, ['class' => 'logo']) ?>
                        </div>
                        <div class="col-md-7">
                            <ul class="menu">
                                <li>
                                    <?= Html::a('Home', Yii::$app->homeUrl . '#intro', ['class' => 'scroll-link']) ?>
                                </li>
                                <li>
                                    <?= Html::a('About', Yii::$app->homeUrl . '#about-us', ['class' => 'scroll-link']) ?>
                                </li>
                                <li>
                                    <?= Html::a('Services', Yii::$app->homeUrl . '#services', ['class' => 'scroll-link']) ?>
                                </li>
                                <li>
                                    <?= Html::a('Portfolio', Yii::$app->homeUrl . '#portfolio', ['class' => 'scroll-link']) ?>
                                </li>
                                <li>
                                    <?= Html::a('Team', Yii::$app->homeUrl . '#team', ['class' => 'scroll-link']) ?>
                                </li>
                                <li>
                                    <?= Html::a('Partners', ['/site/partners']) ?>
                                </li>
                                <?php
                                /*
                                ?>
                                <li>
                                    <?= Html::a('Aida', ['/site/chat']) ?>
                                </li>
                                <?php
                                */
                                ?>
                                <li>
                                    <?= Html::a('Contact', ['/site/contact']) ?>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-2">
                            <ul class="social-menu">
                                <li>
                                    <a href="<?= $linkedin ?>"
                                        class="mdi mdi-linkedin" target="_blank"></a>
                                </li>
                                <li>
                                    <a href="<?= $facebook ?>"
                                        class="mdi mdi-facebook" target="_blank"></a>
                                </li>
                                <li>
                                    <a href="<?= $instagram ?>"
                                        class="mdi mdi-instagram" target="_blank"></a>
                                </li>
                                <li>
                                    <a href="<?= $twitter ?>"
                                        class="mdi mdi-twitter" target="_blank"></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>
            <section class="body-wrapper">
                <?= $content ?>
            </section>
            <?php
        if (!isset($this->params['disableFooter'])) {
            ?>
            <footer class="footer-wrapper">
                <div class="container line-1">
                    <div class="row">
                        <div class="col-md-3">
                            <?= Html::a('', Yii::$app->homeUrl, ['class' => 'logo']) ?>
                            <div class="phrase">A fast growing technology agency proofing success with big
                                accomplishments
                            </div>
                        </div>
                        <div class="col-md-6">
                            <?php
                            if (!empty($branches) && is_array($branches)) {
                                ?>
                            <div class="row">
                                <?php
                                    foreach ($branches as $branch) {
                                        $address = $branch->attr('Address');
                                        $phone = $branch->attr('Phone');
                                        $mobile = $branch->attr('Mobile');
                                        $email = $branch->attr('Email');
                                        $url = $branch->attr('Url'); ?>
                                <div class="col-md-6">
                                    <div class="branch-info">
                                        <h3 class="title"><?= $branch->title ?>
                                        </h3>
                                        <?php
                                                if ($address) {
                                                    ?>
                                        <p class="address"><?= $address ?>
                                        </p>
                                        <?php
                                                }
                                        if ($email) {
                                            ?>
                                        <p class="contact"><span class="type">E:</span>
                                            <span class="hide-email"><?= $email ?></span>
                                        </p>
                                        <?php
                                        }
                                        if ($phone) {
                                            ?>
                                        <p class="contact"><span class="type">P:</span>
                                            <bdi><?= $phone ?></bdi>
                                        </p>
                                        <?php
                                        }
                                        if ($mobile) {
                                            ?>
                                        <p class="contact"><span class="type">M:</span>
                                            <bdi><?= $mobile ?></bdi>
                                        </p>
                                        <?php
                                        }
                                        if ($url) {
                                            ?>
                                        <p class="contact"><span class="type">W:</span>
                                            <a href="<?= $url ?>"
                                                target="_blank"><bdi><?= $url ?></bdi></a>
                                        </p>
                                        <?php
                                        } ?>
                                    </div>
                                </div>
                                <?php
                                    } ?>
                            </div>
                            <?php
                            } ?>
                        </div>
                        <div class="col-md-3">
                            <a href="https://packndot.com/" target="_blank"></a>
                            <?= Html::a('', 'https://packndot.com/', ['class' => 'packndot-logo', 'target' => '_blank']) ?>
                            <div class="phrase">Our Graphic Design & Branding Arm.<br>A sister company of Codendot.
                            </div>
                            <?= Html::a('', 'https://bitminds.co/', ['class' => 'bitminds-logo', 'target' => '_blank']) ?>
                            <div class="phrase">Our Artificial Intelligence Partner.<br>A sister company of Codendot.
                            </div>
                            <?= Html::a('', 'https://foxminds.com/', ['class' => 'foxminds-logo', 'target' => '_blank']) ?>
                            <div class="phrase">Our IT Consultants and Systems Integrator</div>
                        </div>
                    </div>
                </div>
                <div class="container line-2">
                    <div class="row">
                        <div class="col-md-3">
                            <ul class="social-menu dark">
                                <li>
                                    <a href="<?= $linkedin ?>"
                                        class="mdi mdi-linkedin" target="_blank"></a>
                                </li>
                                <li>
                                    <a href="<?= $facebook ?>"
                                        class="mdi mdi-facebook" target="_blank"></a>
                                </li>
                                <li>
                                    <a href="<?= $instagram ?>"
                                        class="mdi mdi-instagram" target="_blank"></a>
                                </li>
                                <li>
                                    <a href="<?= $twitter ?>"
                                        class="mdi mdi-twitter" target="_blank"></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <div class="powered">
                                &copy; All rights reserved. <strong>Codendot <?= date('Y') ?></strong>
                            </div>
                        </div>
                        <div class="col-md-3 links">
                            <?= Html::a('Terms & Conditions', ['/cms/content/index', 'id' => Yii::$app->cms->getId('cms.content.terms')], [
                                'class' => 'link'
                            ]) ?>
                            <?= Html::a('Privacy Policy', ['/cms/content/index', 'id' => Yii::$app->cms->getId('cms.content.privacy')], [
                                'class' => 'link'
                            ]) ?>
                        </div>
                    </div>
                </div>
            </footer>
            <?php
        }
        ?>
            <?= $tawk ?>
        </main>
        <?php $this->endBody() ?>
    </body>

</html>
<?php $this->endPage();
