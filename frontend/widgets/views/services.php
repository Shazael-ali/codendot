<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 1:56 PM
 */

use cnd\cms\models\activerecords\Content;
use common\components\JsonLd;
use yii\helpers\Url;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId('cms.category.services');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

$services = Yii::$app->cache->get('services');

if ($this->beginCache('services-' . $cid, ['dependency' => $dependency])) {
    $services = Yii::$app->cms->getContent()->publishedAndHotest()->category($cid)->all();
    Yii::$app->cache->set('services', $services);
    if (!empty($services) && is_array($services)) {
?>
        <div id="services" class="main-section">
            <div class="container">
                <div class="services">
                    <?php
                    foreach ($services as $service) {
                    ?>
                        <div class="service">
                            <?php
                            ob_start();
                            ?>
                            <div class="head">
                                <span class="icon" style="background-image:url(<?= $service->cover ?>)"></span>
                                <h2 class="title"><?= $service->title ?></h2>
                            </div>
                            <p class="excerpt">
                                <?= $service->excerpt ?>
                            </p>
                            <?php
                            $serviceContent = ob_get_clean();
                            echo $service->url($serviceContent, ['class' => 'inner-service']);
                            ?>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
<?php
    }
    $this->endCache();
}

if (!empty($services) && is_array($services)) {
    foreach ($services as $service) {
        Yii::$app->jsonld->block(function ($jsonld) use ($service) {
            assert($jsonld instanceof JsonLd);
            $jsonld->type('Service')
                ->add('image', $service->cover)
                ->add('name', $service->title)
                ->add('description', $service->excerpt)
                ->add('url', Url::to(['/cms/content/index', 'id' => $service->id], true))
                ->child('provider', function ($jsonld) {
                    $jsonld->type('Organization')
                        ->add('name', 'Codendot')
                        ->add('foundingDate', '2007')
                        ->add('url', 'https://codendot.com')
                        ->child('logo', function ($jsonld) {
                            assert($jsonld instanceof JsonLd);
                            $logo = Yii::$app->helper->getAssetUrl('@frontend/assets/dist/images/logo.png');
                            $jsonld->type('ImageObject')
                                ->add('contentUrl', $logo);
                        });
                });
        });
    }
}
