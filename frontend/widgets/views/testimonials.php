<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 11:09 AM
 */

use cnd\cms\models\activerecords\Content;
use common\components\MobileDetect;
use frontend\widgets\Heading;
use yii\helpers\Json;
use yii\web\View;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId('cms.category.testimonials');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

if ($this->beginCache('clients-testimonials-' . $cid, ['dependency' => $dependency])) {
    $testimonials = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
    if (!empty($testimonials) && is_array($testimonials)) {
?>
        <div id="testimonials" class="main-section">
            <div class="container">
                <?php
                try {
                    echo Heading::widget(['title' => 'What Our Clients Say', 'classes' => 'big-title']);
                } catch (\Throwable $t) {
                }
                ?>
                <div class="testimonials-intro">
                    <div class="splide">
                        <div class="splide__track">
                            <ul class="splide__list">
                                <?php
                                foreach ($testimonials as $testimonial) {
                                ?>
                                    <li class="splide__slide testimonial-client">
                                        <div class="item">
                                            <div class="text"><?= $testimonial->html ?></div>
                                            <div class="client">
                                                <div class="avatar">
                                                    <img src="<?= $testimonial->cover ?>" alt="<?= $testimonial->title ?>">
                                                </div>
                                                <div class="info">
                                                    <h3 class="name"><?= $testimonial->title ?></h3>
                                                    <h4 class="position"><?= $testimonial->attr('Position') ?></h4>
                                                    <h5 class="project"><?= $testimonial->attr('Project') ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
    $this->endCache();
}
$detect = new MobileDetect();
$slides = $detect->isMobile() ? '1' : '3';
$ready = <<< JS
const splideOptions = {
    type   : 'loop',
    perPage: {$slides},
    autoHeight: true,
    perMove: 1,
    focus: 'center',
    start: 1,
    gap: '1em',
    arrows: false,
    pagination: false,
};
const splide = new Splide( '.splide', splideOptions );
splide.mount();
JS;
$this->registerJs($ready);
