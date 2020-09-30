<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/26/2019
 * Time: 8:52 AM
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

$excerpt = '';
//$subCategoryId = isset($content->categories[0]) && $content->categories[0] ? $content->categories[0] : $content->category_id;
if (isset($content->categories[0]) && $content->categories[0]) {
    $subCategoryId = $content->categories[0];
    $excerpt = $content->excerpt;
} else {
    $selectedId = $content->id;
    $subCategoryId = $content->category_id;
    $primaryContent = Yii::$app->cms->getContent()->condition('FIND_IN_SET("' . $subCategoryId . '",categories)>0')->one();
    if ($primaryContent) {
        $excerpt = $primaryContent->excerpt;
    }
}

$pageTitle = $content->attr('page-title');
if ($pageTitle) {
    $this->title = $pageTitle;
}

if ($subCategoryId) {
    $articles = Yii::$app->cms->getContent()->publishedAndHotest()->category($subCategoryId, true)->sort(['position' => SORT_ASC])->all();
    if (!empty($articles) && is_array($articles)) {
        $exist = false;
        $index = -1;
        foreach ($articles as $i => $article) {
            if ($article->id === $content->id) {
                $exist = true;
                $index = $i;
                break;
            }
        }
        if (!$exist) {
            $content = $articles[0];
        }
        try {
            echo PageHeader::widget([
                'title' => $content->title,
                'text' => $excerpt,
                'bg' => 'white',
                'border' => false
            ]);
        } catch (\Throwable $t) {
        }
        $count = count($articles);
?>
        <div class="article-child">
            <div class="container">
                <div class="row">
                    <?php
                    if ($count > 1) {
                    ?>
                        <div class="col-md-3">
                            <ul class="articles-list">
                                <?php
                                foreach ($articles as $article) {
                                ?>
                                    <li <?= $article->id === $content->id ? 'class="active"' : '' ?>>
                                        <?= $article->url($article->title) ?>
                                    </li>
                                <?php
                                }
                                ?>
                            </ul>
                        </div>
                    <?php
                    }
                    ?>
                    <div class="col-md-<?= $count > 1 ? '9' : '12' ?>">
                        <div class="article-view">
                            <picture class="cover">
                                <img src="<?= $content->cover ?>" alt="Flowers" style="width:auto;">
                            </picture>
                            <div class="text">
                                <?= $content->html ?>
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
    }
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
