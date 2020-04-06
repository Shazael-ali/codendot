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
        'border' => false
    ]);
} catch (\Throwable $t) {
}

$cid1 = Yii::$app->cms->getId('cms.category.ecommerce.simples');
$simples = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid1)->all();

$cid2 = Yii::$app->cms->getId('cms.content.ecommerce.help');
$help = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->one($cid2);

$cid3 = Yii::$app->cms->getId('cms.content.ecommerce.development');
$development = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->one($cid3);

$cid4 = Yii::$app->cms->getId('cms.category.ecommerce.features');
$features = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid4)->all();

$cid5 = Yii::$app->cms->getId('cms.content.ecommerce.magento');
$magento = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->one($cid5);

?>
    <div class="e-commerce-page">
        <?php
        if (!empty($simples) && is_array($simples)) {
            ?>
            <div class="steps-area">
                <h2 class="title">SIMPLE & <span class="underline">EASY</span> TO START</h2>
                <div class="container">
                    <div class="row">
                        <?php
                        foreach ($simples as $simple) {
                            ?>
                            <div class="col-md-3">
                                <div class="step">
                                    <div class="icon" style="background-image:url(<?= $simple->cover ?>);"></div>
                                    <h3 class="title"><?= $simple->title ?></h3>
                                    <br>
                                    <p class="text">
                                        <?= $simple->excerpt ?>
                                    </p>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php
        }
        if ($help) {
            ?>
            <div class="help-area">
                <div class="container">
                    <div class="row">
                        <div class="col-md-7 col-push-md-5">
                            <div class="help">
                                <h1 class="title"><?= $help->title ?></h1>
                                <p class="text"><?= $help->excerpt ?></p>
                                <?= Html::a('Get in Touch', Url::current() . '#contact-us', ['class' => 'btn btn-success touch-button']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        if ($development) {
            ?>
            <div class="developer-company-area">
                <div class="container">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="dev">
                                <h3 class="subtitle"><?= $development->excerpt ?></h3>
                                <h4 class="title"><?= $development->title ?></h4>
                                <div class="text">
                                    <?= $development->html ?>
                                </div>
                            </div>
                        </div>
                        <div class="dev icon">
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        if (!empty($features) && is_array($features)) {
            ?>
            <div class="e-commerce-area">
                <h3 class="title">ECOMMERCE FEATURES</h3>
                <p class="excerpt">Below are some eCommerce services we are proud of providing in Codendot:</p>
                <div class="container">
                    <div class="row">
                        <?php
                        foreach ($features as $feature) {
                            ?>
                            <div class="col-md-4">
                                <div class="box">
                                    <div class="icon" style="background-image:url(<?= $feature->cover ?>);"></div>
                                    <div class="title"><?= $feature->title ?></div>
                                    <div class="text"><?= $feature->html ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php
        }
        if ($magento) {
            ?>
            <div class="magneto-area">
                <div class="container">
                    <div class="row">
                        <div class="col-md-5 col-push-md-7">
                            <div class="text-area">
                                <h1 class="title"><?= $magento->title ?></h1>
                                <div class="text"><?= $magento->excerpt ?></div>
                                <div>
                                    <?= Html::a('Get in Touch', Url::current() . '#contact-us', ['class' => 'btn touch-button']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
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
        ->add('description', \yii\helpers\HtmlPurifier::process($content->html))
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
})->block(function ($jsonld) use ($content) {
    assert($jsonld instanceof JsonLd);
    $jsonld->type('WebPage')
        ->add('name', $content->title)
        ->add('description', \yii\helpers\HtmlPurifier::process($content->html));
});
