<?php
/**
 * Created by PhpStorm.
 * Project: beta.codendot
 * Company: Codendot <https://codendot.com>
 * User: User
 * Date: 3/30/2020
 * Time: 10:11 AM
 */

use cnd\cms\models\activerecords\Content;
use frontend\widgets\Heading;
use yii\helpers\Html;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId($this->context->categoryId);

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

if ($this->beginCache('portfolio-' . $cid, ['dependency' => $dependency])) {

    $projects = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
    if (!empty($projects) && is_array($projects)) {
        ?>
        <div class="projects">
            <div class="container">
                <?php
                try {
                    echo Heading::widget(['title' => $this->context->title]);
                } catch (\Throwable $t) {

                }
                ?>
                <div class="row">
                    <?php
                    foreach ($projects as $project) {
                        ?>
                        <div class="col-md-4">
                            <?= Html::a('', ['/cms/content/index', 'id' => $project->id], [
                                'style' => 'background-image:url(' . $project->cover . ')',
                                'class' => 'project',
                            ]) ?>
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
