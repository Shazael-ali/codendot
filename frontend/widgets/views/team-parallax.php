<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/28/2019
 * Time: 10:27 AM
 *
 * @var $this View
 */

use yii\web\View;
use cnd\cms\models\activerecords\Content;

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
        <div id="team-parallax">
            <div class="big-title">the guys behind the scene!<br><b>Our team</b></div>
            <div class="inner-team">
                <?php
                foreach ($team as $employee) {
                    $style = '';
                    if(Yii::$app->image->getDefaultImage() !== $employee->cover){
                        $style = 'background: url('.$employee->cover.') no-repeat center';
                    }
                    ?>
                    <div class="employee">
                        <div class="inner-employee team-tilt">
                            <div class="avatar" style="<?= $style ?>"></div>
                            <h3 class="name"><span class="middle"><?= $employee->title ?></span></h3>
                            <h4 class="position"><span class="middle"><?= $employee->attr('role') ?></span></h4>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }
    $this->endCache();
}
$ready = <<< JS
$('.team-tilt').tilt({
    reset: true
})
JS;
$this->registerJs($ready);
