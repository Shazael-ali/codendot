<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/23/2019
 * Time: 3:07 PM
 *
 */

use cnd\admin\models\activerecords\Setting;
use cnd\cms\models\activerecords\Content;
use common\components\JsonLd;
use frontend\widgets\ContactUs;
use frontend\widgets\PageHeader;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);
$this->params['disableFooter'] = true;

$cid = Yii::$app->cms->getId('cms.category.products');

$pageTitle = $content->attr('page-title');
if ($pageTitle) {
    $this->title = $pageTitle;
}

// $products = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
$cover = null;
if (isset($content->gallery[1])) {
    $cover = $content->gallery[1];
    if (Yii::$app->helper->isJson($content->gallery[1])) {
        $cover = Json::decode($content->gallery[1]);
    }
}
?>
<div class="solutions-page">
    <div class="cover" style="--image:url(<?= $cover ? $cover['url'] : '' ?>);"></div>
    <div class="info">
        <div class="wrapper">
            <div class="bread-crumb">
                <div class="up">Services /</div>
                <div class="name"><?= $content->title ?></div>
            </div>
            <h1 class="title"><?= $content->title ?></h1>
            <div class="video">
                <!-- 16:9 aspect ratio -->
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/Fja2i5GDtmw?autoplay=0&rel=0" frameborder="0" allowfullscreen title="Mobile App Development Process Flow"></iframe>
                </div>
            </div>
            <div class="text">
                <?= \yii\helpers\HtmlPurifier::process($content->html) ?>
            </div>
            <?php
            /*if (!empty($products) && is_array($products)) {
                    foreach ($products as $product) {
                        ?>
                        <h2 class="title"><?= $product->title ?></h2>
                        <?php
                        if ($product->cover) {
                            ?>
                            <div class="image">
                                <img src="<?= $product->cover ?>">
                            </div>
                            <?php
                        }
                        ?>
                        <div class="text">
                            <?= \yii\helpers\HtmlPurifier::process($product->html) ?>
                        </div>
                        <?php
                    }
                }*/
            ?>
        </div>
    </div>
</div>
<?php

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
