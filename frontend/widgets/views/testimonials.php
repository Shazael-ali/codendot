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
        <div id="testimonials">
            <div class="big-title-2">What our clients say<br><b>Testimonials</b></div>
            <div class="testimonials-intro">
                <div class="slider">
                    <?php
                    foreach ($testimonials as $testimonial) {
                        ?>
                        <div class="testimonial-client">
                            <blockquote class="text"><?= $testimonial->html ?></blockquote>
                            <div class="client">
                                <div class="avatar">
                                    <img src="<?= $testimonial->cover ?>"
                                         alt="<?= $testimonial->title ?>">
                                </div>
                                <div class="info">
                                    <h3 class="name"><?= $testimonial->title ?></h3>
                                    <h4 class="position"><?= $testimonial->attr('position') ?></h4>
                                    <h5 class="project"><?= $testimonial->attr('project') ?></h5>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php
        $ready = <<< JS
$('.testimonials-intro .slider').slick({
    dots: false,
    arrows: false,
    infinite: true,
    speed: 300,
    slidesToShow: 1,
    adaptiveHeight: true,
    mobileFirst: true
});
$('.no-fouc').removeClass('no-fouc');
JS;
        $this->registerJs($ready);
    }
    $this->endCache();
}
