<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/5/2019
 * Time: 9:06 AM
 */

use cnd\admin\models\activerecords\Setting;
use cnd\cms\models\activerecords\Content;
use cnd\cms\models\activerecords\GalleryMedia;
use common\components\JsonLd;
use frontend\widgets\PageHeader;
use frontend\widgets\Share;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);

$navigationRow = function ($function, $compare, $compareElse) use ($content) {
    $tableName = Content::getTableSchema()->name;
    $conditions = 'and c.original_id is NULL and c.language is null and (c.category_id=' . $content->category_id . ' or FIND_IN_SET("' . $content->category_id . '",c.categories)>0) and c.status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')';
    $query = function ($function, $compare) use ($content, $conditions) {
        return 'select c.id, l.title from ' . Content::getTableSchema()->name . ' c inner join ' . Content::getTableSchema()->name . ' l on (c.id = l.original_id)  where c.id = (select ' . $function . '(c.id) from ' . Content::getTableSchema()->name . ' c where id ' . $compare . ' :id ' . $conditions . ')';
    };

    $row = Yii::$app->db->createCommand($query($function, $compare) . $conditions, [
        ':id' => $content->id,
    ])->queryOne();

    if (!$row) {
        $compare = $compareElse;
        $row = Yii::$app->db->createCommand($query($function, $compare) . $conditions, [
            ':id' => $content->id,
        ])->queryOne();
    }
    return $row;
};
$prev = $navigationRow('max', '<', '>');
$next = $navigationRow('min', '>', '<');

$ids = [$content->id];
if ($prev) {
    $ids[] = $prev['id'];
}
if ($next) {
    $ids[] = $next['id'];
}
$others = Yii::$app->cms->getContent()->publishedAndHotest()->category($content->category_id)->condition(['not in', 'id', $ids])->sort('RAND()')->page(1, 3)->all();

try {
    echo PageHeader::widget([
        'title' => $content->title,
        'text' => $content->excerpt,
        'bg' => 'white',
        'border' => 'blue'
    ]);
} catch (\Throwable $t) {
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
?>
    <div id="project-page">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="description">
                        <?= $content->html ?>
                    </div>
                    <?php
                    $gallery = $content->advancedGallery;
                    if ($gallery) {
                        $media = $gallery->media;
                        if (!empty($media) && is_array($media)) {
                            ?>
                            <div class="images">
                                <?php
                                foreach ($media as $file) {
                                    if ($file->type == GalleryMedia::TYPE_IMAGE && isset($file->file[0])) {
                                        $f = $file->file[0];
                                        if (Yii::$app->helper->isJson($f)) {
                                            $f = Json::decode($f);
                                        }
                                        ?>
                                        <a href="<?= $f['url'] ?>" class="image"
                                           data-fancybox="project-<?= $content->id ?>">
                                            <img src="<?= $f['url'] ?>" class="img-responsive">
                                        </a>
                                        <?php
                                        $images[] = $f['url'];
                                    }
                                }
                                ?>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
                <div class="col-md-4">
                    <?php
                    $list = [];
                    $list['Technology'] = $content->attr('Technology');
                    $list['Date'] = $content->attr('Date');
                    $list['Category'] = $content->category->name;
                    $list['Status'] = $content->attr('Status');
                    $list['Link'] = $content->attr('Link');
                    //try {
                    $list['Share'] = Share::widget();
                    //} catch (\Throwable $t) {
                    //}
                    $list = array_filter($list, function ($item) {
                        return $item;
                    });
                    if (!empty($list) && is_array($list)) {
                        ?>
                        <ul class="data-list">
                            <?php
                            foreach ($list as $name => $value) {
                                if ($name === "Link") {
                                    $value = Html::a($value, $value, ['target' => '_blank']);
                                }
                                ?>
                                <li>
                                    <h4 class="name"><?= $name ?></h4>
                                    <div class="value"><?= $value ?></div>
                                </li>
                                <?php
                            }
                            ?>
                        </ul>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <ul class="navigation">
                <li class="prev">
                    <?php
                    if ($prev) {
                        echo Html::a('<span class="inner"><i class="fa fa-angle-left" aria-hidden="true"></i><span class="name">' . $prev['title'] . '</span></span>', ['/cms/content/index', 'id' => $prev['id']]);
                    }
                    ?>
                </li>
                <li class="list">
                    <?= Html::a('<i class="fa fa-th-large" aria-hidden="true"></i>', Yii::$app->homeUrl . '#portfolio') ?>
                </li>
                <li class="next">
                    <?php
                    if ($next) {
                        echo Html::a('<span class="inner"><span class="name">' . $next['title'] . '</span><i class="fa fa-angle-right" aria-hidden="true"></i></span>', ['/cms/content/index', 'id' => $next['id']]);
                    }
                    ?>
                </li>
            </ul>
            <?php
            if (!empty($others) && is_array($others)) {
                ?>
                <div class="others">
                    <div class="container">
                        <h2 class="title">Other Projects</h2>
                        <div class="list">
                            <?php
                            foreach ($others as $other) {
                                ob_start()
                                ?>
                                <div class="name">
                                    <?= $other->title ?>
                                </div>
                                <?php
                                echo $other->url(ob_get_clean(), ['class' => 'item', 'style' => 'background-image:url(' . $other->cover . ')']);
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
<?php

Yii::$app->jsonld->block(function ($jsonld) use ($content, $images) {
    assert($jsonld instanceof JsonLd);
    $jsonld->type('WebSite')
        ->add('author', 'https://codendot.com')
        ->add('creator', 'https://codendot.com')
        ->add('name', $content->title)
        ->add('description', $content->html)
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
});


