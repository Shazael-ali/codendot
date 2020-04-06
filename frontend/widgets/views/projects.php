<?php
/**
 * Created by PhpStorm.
 * Project: beta.codendot
 * Company: Codendot <https://codendot.com>
 * User: User
 * Date: 3/30/2020
 * Time: 10:11 AM
 */

use cnd\cms\models\activerecords\Category;
use cnd\cms\models\activerecords\Content;
use common\components\JsonLd;
use frontend\widgets\Heading;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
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
        $categoriesIds = [];
        ob_start();
        foreach ($projects as $project) {
            /**
             * @var $project Content
             */
            $dataCategories = [];
            if (!empty($project->categories) && is_array($project->categories)) {
                foreach ($project->categories as $categoryId) {
                    $dataCategories[] = 'category-' . $categoryId . '="' . $categoryId . '"';
                }
            }
            ?>
            <div class="col-md-4 project-wrapper" <?= implode(' ', $dataCategories) ?>>
                <div class="project">
                    <?= Html::a('', ['/cms/content/index', 'id' => $project->id], [
                        'style' => 'background-image:url(' . $project->cover . ')',
                        'class' => 'cover',
                    ]) ?>
                </div>

            </div>
            <?php
            $categoriesIds = array_unique(array_merge($categoriesIds, $project->categories));
            if ($this->context->isProducts) {
                Yii::$app->jsonld->block(function ($jsonld) use ($project) {
                    assert($jsonld instanceof JsonLd);
                    $jsonld->type('Product')
                        ->add('image', $project->cover)
                        ->add('name', $project->title)
                        ->add('category', $project->category ? $project->category->name : '--')
                        ->add('description', $project->excerpt);
                });
            }else{
                Yii::$app->jsonld->block(function ($jsonld) use ($project) {
                    assert($jsonld instanceof JsonLd);
                    $jsonld->type('WebPage')
                        ->add('name', $project->title)
                        ->add('description', $project->excerpt);
                });
            }
        }
        $items = ob_get_clean();
        ?>
        <div class="projects<?= count(array_filter($categoriesIds)) > 0 ? ' tagged' : '' ?>">
            <div class="container">
                <?php
                try {
                    echo Heading::widget(['title' => $this->context->title]);
                } catch (\Throwable $t) {

                }
                $categories = ArrayHelper::map(Category::find()->where(['id' => $categoriesIds])->all(), 'id', 'name');
                if (!empty($categories) && is_array($categories)) {
                    ?>
                    <ul class="categories-filter">
                        <li>
                            <a href="#" data-id="0" class="active">All</a>
                        </li>
                        <?php
                        foreach ($categories as $id => $name) {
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
                        'categories' => Json::encode($categories),
                    ],
                ])
                ?>
            </div>
        </div>
        <?php
    }
    $this->endCache();
}
