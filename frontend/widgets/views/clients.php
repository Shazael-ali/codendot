<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/12/2019
 * Time: 1:52 PM
 *
 * @var $this View
 */

use cnd\cms\models\activerecords\Content;
use frontend\widgets\Heading;
use yii\helpers\Url;
use yii\web\View;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId('cms.category.clients');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

if ($this->beginCache('clients-' . $cid, ['dependency' => $dependency])) {

    $clients = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
    if (!empty($clients) && is_array($clients)) {
?>
        <div class="container">
            <?php
            try {
                echo Heading::widget(['title' => 'Our Clients', 'classes' => 'big-title']);
            } catch (\Throwable $t) {
            }
            ?>
        </div>
        <div id="clients" class="main-section">
            <div class="container">
                <div class="row">
                    <?php
                    foreach ($clients as $client) {
                    ?>
                        <div class="col-6 col-md-3">
                            <div class="client-box" style="background-image:url(<?= $client->cover ?>);"></div>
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
