<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/4/2019
 * Time: 3:06 PM
 */

use cnd\admin\models\activerecords\Setting;
use cnd\cms\models\activerecords\Content;
use common\components\JsonLd;
use frontend\widgets\ContactUs;
use frontend\widgets\PageHeader;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);

try {
    echo PageHeader::widget([
        'title' => $content->title,
        'text' => $content->excerpt,
        'bg' => 'white',
        'border' => 'blue'
    ]);
} catch (\Throwable $t) {
}

?>
    <div id="e-commerce-page">
        <div class="steps-area">
            <h2 class="title">SIMPLE & <span class="underline">EASY</span> TO START</h2>
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="step drive">
                            <div class="icon"></div>
                            <h3 class="title">Drive your business</h3>
                            <br>
                            <p class="text">
                                Manage your products, orders, customer relationships, and track your statistics
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="step mobile">
                            <div class="icon"></div>
                            <h3 class="title">Mobile App integration</h3>
                            <br>
                            <p class="text">
                                Provides you with innovative ways to work effectively & gives you the option of
                                utilizing your complete infrastructure behind your applications
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="step attract">
                            <div class="icon"></div>
                            <h3 class="title">Atrract visitors</h3>
                            <br>
                            <p class="text">
                                Share your content on the social networks and your blog and attract more visitors
                            </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="step sell">
                            <div class="icon"></div>
                            <h3 class="title">Sell globally</h3>
                            <br>
                            <p class="text">
                                Easily present your store in several different languages and currencies – your business
                                has no borders!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="help-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-7 col-push-md-5">
                        <div class="help">
                            <h1 class="title">HOW CAN WE HELP YOU?</h1>
                            <p class="text">Our team are ready to show you how Magento can boost your business… and your
                                bottom line.</p>
                            <?= Html::a('Get in Touch',Url::current().'#contact-us',['class'=>'btn btn-success touch-button']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="developer-company-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-7">
                        <div class="dev">
                            <h3 class="subtitle">Codendot is a pioneer e-commerce</h3>
                            <h4 class="title">DEVELOPMENT COMPANY!</h4>

                            <p class="text">Codendot is an industry dominant eCommerce Development Company in Lebanon,
                                and
                                the middle east, delivering tailor-made websites that have excellent design and smooth
                                user
                                interface.<br>
                                We have provided multichannel eCommerce solutions for all type of businesses; small, mid
                                as
                                well as large sized. We revamp or create new eCommerce sites and web stores that have
                                the
                                capability to engage more audience.
                                <br><br>
                                Our Complete eCommerce Solution offers a comprehensive suite of tools to take complete
                                control of the look, feel and functionality of your site (web store) and deliver a great
                                online
                                shopping experience to your customers. Behind this lies an exhaustive array of
                                analytical
                                options,
                                providing a deep insight into your customers to help grow online sales and revenue, with
                                tools to attract more traffic, engage shoppers and drive conversions.
                                <br><br>
                                In addition, our eCommerce solution is designed with SEO (search engine optimization) in
                                mind by generating SEO-friendly URLs, meaningful domain names, a Google sitemap,
                                customized
                                meta
                                keywords, and descriptions, so it’s easy for customers to find your products online.</p>

                        </div>
                    </div>

                    <div class="dev icon">
                    </div>
                </div>
            </div>
        </div>
        <div class="e-commerce-area">
            <h3 class="title">ECOMMERCE FEATURES</h3>
            <p class="excerpt">Below are some eCommerce services we are proud of providing in Codendot:</p>
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="box">
                            <div class="icon payment-icon"></div>
                            <div class="title"> Payment Gateway Integration</div>
                            <div class="text">Codendot provides secure and trusted payment gateway
                                integration services. Whether you are a retail online shopping site,
                                subscription-based website, B2B-B2C ecommerce site, or nonprofit site,
                                our flawless payment gateway integration service ensures a high-quality
                                secure integration, with real-time authorization and transactions.<br><br>
                                Security is a key component in Codednot, we make sure our developers
                                implement solutions with tight out-of-the-box PayPal, Braintree,
                                and Authorize.net payment gateways.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="box">
                            <div class="icon cart-icon"></div>
                            <div class="title">Shopping Cart Development</div>
                            <div class="text">We help online businesses by building a comprehensive and functional
                                shopping
                                cart that provides a seamless online shopping experience to customers. ecommerce
                                business in
                                Lebanon and the region can boost their online sales with custom-made shopping carts that
                                have an array of options for the convenience of customers.<br><br>
                                We ensure that the shopping cart developed has an SEO (Search Engine Optimization)
                                friendly
                                design, user-friendly navigation and several useful features to draw in more business
                                like
                                Social media marketing design.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="box">
                            <div class="icon e-commerce-app-icon"></div>
                            <div class="title">E-Commerce / M-Commerce application</div>
                            <div class="text">We build fully responsive and competent mobile-supportive M-Commerce
                                applications that make your customers’ experience on smartphones or tablets smooth and
                                enjoyable! You have an idea — we know how to make it real.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="box">
                            <div class="icon b2b-icon"></div>
                            <div class="title">B2B-B2C eCommerce Development</div>
                            <div class="text">Our core focus in Codendot is providing end-to-end B2B-B2C eCommerce
                                solutions
                                right from consulting, analysis, design, and robust development capabilities.<br><br>
                                We are B2B-B2C e-Commerce software solutions specialists, passionate about delivering
                                the
                                best results to clients.<br><br>
                                Our team of e-Commerce web programmers and UI designers deliver B2B-B2C solutions that
                                are
                                uniquely tailored to meet your business needs.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="box">
                            <div class="icon solution-icon"></div>
                            <div class="title">Codendot e-Commerce solution</div>
                            <div class="text">E-Commerce Website Design & Development<br>
                                E-Commerce Website Support & Maintenance<br>
                                E-Commerce Responsive Web Design<br>
                                E-Commerce web hosting<br>
                                M-Commerce (mobile Commerce) Design and Development<br>
                                Multi-Channel eCommerce<br>
                                Integrated Payment Gateway Solutions<br>
                                Integrated Shopping Cart Development
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="box">
                            <div class="icon deliverable-icon"></div>
                            <div class="title">Codendot Deliverables</div>
                            <div class="text">Dedicated E-commerce and M-commerce Developers<br>
                                Business Analysis Reports (Business Requirements Documents and Detailed Design
                                Documents)<br>
                                Rich Website Design<br>
                                Implementation of UX (User Experience)<br>
                                Easy to Navigate Website<br>
                                obust & Reusable Code<br>
                                The inclusion of High-End Functionality<br>
                                Mobile App Integration<br>
                                Back-end Admin Console<br>
                                Analytics and Business Intelligence Reporting platforms
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="magneto-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-5 col-push-md-7">
                        <div class="text-area">
                            <h1 class="title">WHY DO WE USE MAGNETO?</h1>
                            <div class="text">Magento is the most popular commerce platform in the world and our preferred
                                platform in Codendot.
                            </div>
                            <div>
                                <?= Html::a('Get in Touch',Url::current().'#contact-us',['class'=>'btn touch-button']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
try {
    echo ContactUs::widget();
} catch (Throwable $t) {
}

$images = [];
if (!empty($content->gallery) && is_array($content->gallery)) {
    foreach ($content->gallery as $photo) {
        if (Yii::$app->helper->isJson($photo)) {
            $photo = Json::decode($photo);
        }
        $images[] = $photo['url'];
    }
}

$serviceOutput = Setting::get('json.ld.service.output', 'web app and mobile application');
Yii::$app->jsonld->block(function ($jsonld) use ($content, $images, $serviceOutput) {
    assert($jsonld instanceof JsonLd);
    $jsonld->type('Service')
        ->add('name', $content->title)
        ->add('description', $content->excerpt)
        ->add('serviceOutput', $serviceOutput)
        ->child('image', function ($jsonld) use ($content, $images, $serviceOutput) {
            assert($jsonld instanceof JsonLd);
            if (!empty($images) && is_array($images)) {
                foreach ($images as $image) {
                    $jsonld->item(function ($jsonld) use ($image) {
                        assert($jsonld instanceof JsonLd);
                        $jsonld->type('ImageObject')
                            ->add('contentUrl', $image);
                    });
                }
            }
        });
})->block(function ($jsonld) {
    assert($jsonld instanceof JsonLd);
    $jsonld->type('BreadcrumbList')->child('itemListElement', function ($jsonld) {
        assert($jsonld instanceof JsonLd);
        $jsonld
            ->item(function ($jsonld) {
                assert($jsonld instanceof JsonLd);
                $jsonld->type('ListItem')
                    ->add('position', 1)
                    ->child('item', function ($jsonld) {
                        assert($jsonld instanceof JsonLd);
                        $jsonld->id(Url::to(['/site/index'], true))->add('name', Yii::$app->name);
                    });
            })
            ->item(function ($jsonld) {
                assert($jsonld instanceof JsonLd);
                $jsonld->type('ListItem')
                    ->add('position', 2)
                    ->child('item', function ($jsonld) {
                        assert($jsonld instanceof JsonLd);
                        $jsonld->id(Url::to(['/site/index'], true) . '#services')->add('name', 'Services');
                    });
            })
            ->item(function ($jsonld) {
                assert($jsonld instanceof JsonLd);
                $jsonld->type('ListItem')
                    ->add('position', 3)
                    ->child('item', function ($jsonld) {
                        assert($jsonld instanceof JsonLd);
                        $jsonld->id(Url::canonical())->add('name', $this->title);
                    });
            });
    });
});
