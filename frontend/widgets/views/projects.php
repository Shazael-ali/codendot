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
use cnd\cms\models\activerecords\Tag;
use frontend\widgets\Heading;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;
use yii\helpers\Json;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId($this->context->categoryId);

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

if ($this->beginCache('portfolio-' . $cid, ['dependency' => $dependency])) {
    $projects = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
    if (!empty($projects) && is_array($projects)) {
        $tagsIds = [];
        ob_start();
        foreach ($projects as $project) {
            $dataTags = [];
            if (!empty($project->tags) && is_array($project->tags)) {
                foreach ($project->tags as $tagId) {
                    $dataTags[] = 'tag-' . $tagId . '="' . $tagId . '"';
                }
            }
            ?>
            <div class="col-md-4 project-wrapper" <?= implode(' ', $dataTags) ?>>
                <?= Html::a('', ['/cms/content/index', 'id' => $project->id], [
                    'style' => 'background-image:url(' . $project->cover . ')',
                    'class' => 'project',
                ]) ?>
            </div>
            <?php
            $tagsIds = array_unique(array_merge($tagsIds, $project->tags));
        }
        $items = ob_get_clean();
        ?>
        <div class="projects<?= count(array_filter($tagsIds)) > 0 ? ' tagged' : '' ?>">
            <div class="container">
                <?php
                try {
                    echo Heading::widget(['title' => $this->context->title]);
                } catch (\Throwable $t) {

                }
                $tags = ArrayHelper::map(Tag::find()->where(['id' => $tagsIds])->all(), 'id', 'name');
                if (!empty($tags) && is_array($tags)) {
                    ?>
                    <ul class="tags-filter">
                        <li>
                            <a href="#" data-id="0" class="active">All</a>
                        </li>
                        <?php
                        foreach ($tags as $id => $name) {
                            ?>
                            <li>
                                <a href="#" data-id="<?= $id ?>"><?= $name ?></a>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                    <?php
                }
                echo Html::tag('div', $items, [
                    'class' => 'row',
                    'data' => [
                        'tags' => Json::encode($tags),
                    ],
                ])
                ?>
            </div>
        </div>
        <?php
    }
    $this->endCache();
}
