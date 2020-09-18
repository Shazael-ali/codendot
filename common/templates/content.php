<?php

use cnd\admin\models\activerecords\Setting;
use cnd\cms\models\activerecords\Content;
use common\components\JsonLd;
use frontend\widgets\PageTitle;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);

try {
    echo PageTitle::widget([
        'title' => $content->title,
    ]);
} catch (\Throwable $t) {
}
?>
<div class="article-content">
    <div class="container">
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
Yii::$app->jsonld->block(function ($jsonld) {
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
