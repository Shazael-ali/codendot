<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/5/2019
 * Time: 9:06 AM
 */

use cnd\cms\models\activerecords\Category;
use cnd\cms\models\activerecords\Content;
use cnd\cms\models\activerecords\Tag;
use common\components\JsonLd;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;
use common\helpers\ShareUrl;

assert($this instanceof View);
assert($content instanceof Content);
$this->params['disableFooter'] = true;

?>
    <div class="project-page">
        <div class="slider" style="--color:<?= $content->attr('Color', '#FFF') ?>">
            <?php
            if ($content->advancedGallery) {
                $images = $content->advancedGallery->media;
                $dots = [];
                if (!empty($images) && is_array($images)) {
                    ?>
                    <div class="wrapper">
                        <?php
                        $i = 0;
                        foreach ($images as $image) {
                            if (isset($image->file[0])) {
                                $m = $image->file[0];
                                if (!is_array($m) && Yii::$app->helper->isJson($m)) {
                                    $m = Json::decode($m);
                                }
                                echo Html::tag('div', '', [
                                    'class' => 'image i-' . $i,
                                    'style' => '--image:url("' . $m['url'] . '");--position:'.$image->description.';',
                                ]);
                                $dots[] = '<a href="#" class="dot d-' . $i . '" data-index="' . $i . '" style="--color:' . $content->attr('Color', '#FFF') . '"></a>';
                                $i++;
                            }
                        }
                        ?>
                    </div>
                    <div class="navigation">
                        <a href="#" class="mdi mdi-arrow-left left"></a>
                        <a href="#" class="mdi mdi-arrow-right right"></a>
                    </div>
                    <div class="dots"><?= implode('', $dots) ?></div>
                    <?php
                }
            }
            ?>
        </div>
        <div class="info">
            <div class="bread-crumb">
                <div class="up">Projects /</div>
                <div class="name"><?= $content->title ?></div>
            </div>
            <div class="groups">
                <?php
                $categories = Category::find()->where(['id' => $content->categories])->all();
                if (!empty($categories) && is_array($categories)) {
                    ?>
                    <div class="categories">
                        <?php
                        foreach ($categories as $category) {
                            ?>
                            <div class="name"
                                 style="--color:<?= $content->attr('Color', '#FFF') ?>"><?= $category->name ?></div>
                            <?php
                        }
                        ?>
                    </div>
                    <?php
                }
                $tags = Tag::find()->where(['id' => $content->tags])->all();
                if (!empty($tags) && is_array($tags)) {
                    ?>
                    <div class="tags">
                        <?php
                        foreach ($tags as $tag) {
                            ?>
                            <div class="name">#<?= $tag->name ?></div>
                            <?php
                        }
                        ?>
                    </div>
                    <?php
                }
                ?>
                <div class="attrs">
                    <div class="name">#<?= $content->attr('Technology', '') ?></div>
                </div>
            </div>
            <h1 class="title"><?= $content->title ?></h1>
            <div class="text">
                <?= \yii\helpers\HtmlPurifier::process($content->html) ?>
            </div>
            <div class="website">
                <?= Html::a(
                    $content->attr('Link', ''),
                    $content->attr('Link', ''),
                    [
                        'style' => '--color:' . $content->attr('Color', '#FFF'),
                        'target' => '_blank'

                    ]
                ) ?>
            </div>
            <div class="share">
                <?= Html::a(
                    '',
                    ShareUrl::linkedin(Url::canonical(), $content->title),
                    [
                        'class' => 'linkedin mdi mdi-linkedin',
                        'style' => '--color:' . $content->attr('Color', '#FFF') . ';--title:"Linkedin";',
                        'target' => '_blank'
                    ]
                ) ?>
                <?= Html::a(
                    '',
                    ShareUrl::whatsapp(Url::canonical(), $content->title),
                    [
                        'class' => 'whatsapp mdi mdi-whatsapp',
                        'style' => '--color:' . $content->attr('Color', '#FFF') . ';--title:"Whatsapp";',
                        'target' => '_blank'
                    ]
                ) ?>
                <?= Html::a(
                    '',
                    ShareUrl::facebook(Url::canonical()),
                    [
                        'class' => 'facebook mdi mdi-facebook',
                        'style' => '--color:' . $content->attr('Color', '#FFF') . ';--title:"Facebook";',
                        'target' => '_blank'
                    ]
                ) ?>
                <?= Html::a(
                    '',
                    ShareUrl::twitter(Url::canonical(), $content->title, 'Codendot'),
                    [
                        'class' => 'twitter mdi mdi-twitter',
                        'style' => '--color:' . $content->attr('Color', '#FFF') . ';--title:"Twitter";',
                        'target' => '_blank'
                    ]
                ) ?>
                <?= Html::a(
                    '',
                    ShareUrl::pinterest(Url::canonical(), $content->title, $content->cover),
                    [
                        'class' => 'pinterest mdi mdi-pinterest',
                        'style' => '--color:' . $content->attr('Color', '#FFF') . ';--title:"Pinterest";',
                        'target' => '_blank'
                    ]
                ) ?>
                <?= Html::a(
                    '',
                    ShareUrl::email(Url::canonical(), $content->title),
                    [
                        'class' => 'email mdi mdi-email',
                        'style' => '--color:' . $content->attr('Color', '#FFF') . ';--title:"Email";',
                        'target' => '_blank'
                    ]
                ) ?>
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

Yii::$app->jsonld->block(function ($jsonld) use ($content, $images) {
    assert($jsonld instanceof JsonLd);
    $jsonld->type('WebSite')
        ->add('author', 'https://codendot.com')
        ->add('creator', 'https://codendot.com')
        ->add('name', $content->title)
        ->add('description', \yii\helpers\HtmlPurifier::process($content->html))
        ->add('isFamilyFriendly', true)
        ->child('image', function ($jsonld) use ($content, $images) {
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
                        $jsonld->id(Url::to(['/site/index'], true) . '#portfolio')->add('name', 'Portfolio');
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

$ready = <<< JS
goToSlide(currentIndex);
$('.slider .dots a').on('click', function(e){
    e.preventDefault();
    goToSlide(parseInt($(this).data('index')));
});
$('.slider .navigation .left').on('click', function(e){
    e.preventDefault();
    goToSlide(currentIndex - 1);
});
$('.slider .navigation .right').on('click', function(e){
    e.preventDefault();
    goToSlide(currentIndex + 1);
});
JS;
$script = <<< JS
var currentIndex = 0;
function goToSlide(index){
    if(index < 0){
        index = $('.slider .wrapper .image').length - 1;
    }else if(index > $('.slider .wrapper .image').length - 1){
        index = 0;
    }
    if($('.slider .wrapper .image.active').index() !== index){
        $('.slider .wrapper .image.active').removeClass('active').hide();
        $('.slider .wrapper .image.i-'+index).addClass('active').show();
        $('.slider .dots a.active').removeClass('active');
        $('.slider .dots a.d-'+index).addClass('active');
    }
    currentIndex = index;
}
JS;
$this->registerJs($ready);
$this->registerJs($script, View::POS_END);


