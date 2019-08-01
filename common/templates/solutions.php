<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/23/2019
 * Time: 3:07 PM
 *
 */

use cnd\cms\models\activerecords\Content;
use frontend\widgets\ContactUs;
use frontend\widgets\PageHeader;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);

try {
    echo PageHeader::widget([
        'title' => $content->title,
        'text' => $content->excerpt,
    ]);
} catch (\Throwable $t) {
}

$cid = Yii::$app->cms->getId('cms.category.services.solutions');

$projects = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
?>
<div id="solutions-page">
    <div class="main-text">
        <div class="container">
            <?= $content->html ?>
        </div>
    </div>
    <?php
    if(!empty($projects) && is_array($projects)){
        ?>
        <div class="projects">
            <?php
            foreach($projects as $project){
                ?>
                <div class="project">
                    <div class="content">
                        <?= preg_replace('/<br[^>]*>/i','',$project->html) ?>
                    </div>
                    <div class="image" style="background-image:url(<?= $project->cover ?>);"></div>
                </div>
                <?php
            }
            ?>
        </div>
        <?php
    }
    ?>
</div>
<?php
try {
    echo ContactUs::widget();
} catch (Throwable $t) {
}
