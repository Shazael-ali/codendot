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

?>
    <pre><code><?= Json::encode($content->toArray()) ?></code><pre>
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


