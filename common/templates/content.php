<?php

use cnd\cms\models\activerecords\Content;
use frontend\widgets\PageTitle;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);

try {
    echo PageTitle::widget([
        'title' => $content->title,
    ]);
} catch (\Throwable $t) {
}
?>
<div class="article-content">
    <div class="container">
        <div class="article-view">
            <picture class="cover">
                <img src="<?= $content->cover ?>" alt="Flowers" style="width:auto;">
            </picture>
            <div class="text">
                <?= $content->html ?>
            </div>
        </div>
    </div>
</div>
