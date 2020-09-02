<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/11/2019
 * Time: 8:10 AM
 *
 * @var $this View
 */

use cnd\cms\models\activerecords\Content;
use common\components\JsonLd;
use frontend\widgets\Heading;
use yii\web\View;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId('cms.category.team');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

if ($this->beginCache('team-' . $cid, ['dependency' => $dependency])) {

    $team = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
    if (!empty($team) && is_array($team)) {
?>
        <div id="team" class="main-section">
            <div class="container">
                <?php
                try {
                    echo Heading::widget(['title' => 'Our Geek Crew']);
                } catch (\Throwable $t) {
                }
                ?>
                <div class="row">
                    <?php
                    foreach ($team as $employee) {
                        $cover = $employee->images[0]->url ?? Yii::$app->image->defaultUser;
                        $coverHover = $employee->images[1]->url ?? Yii::$app->image->defaultUser;
                    ?>
                        <div class="col-md-4">
                            <div class="employee">
                                <img src="<?= $cover ?>" class="preload">
                                <img src="<?= $coverHover ?>" class="preload">
                                <div class="image" style="--background:url(<?= $cover ?>);--background-hover:url(<?= $coverHover ?>);">
                                </div>
                                <div class="info">
                                    <h3 class="name"><span class="middle"><?= $employee->title ?></span></h3>
                                    <h4 class="role"><span class="middle"><?= $employee->attr('Role') ?></span></h4>
                                    <?php
                                    if ($employee->excerpt) {
                                    ?>
                                        <p class="description"><?= $employee->excerpt ?></p>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php
                        Yii::$app->jsonld->block(function ($jsonld) use ($employee) {
                            assert($jsonld instanceof JsonLd);
                            $jsonld->type('Person')
                                ->add('image', $employee->cover)
                                ->add('name', $employee->title)
                                ->add('jobTitle', $employee->attr('Role'));
                        });
                    }
                    ?>
                </div>
            </div>
        </div>
<?php
    }
    $this->endCache();
}
