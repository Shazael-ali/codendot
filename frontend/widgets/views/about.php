<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/10/2019
 * Time: 9:57 AM
 */

$about = Yii::$app->cms->getContent()->publishedAndHotest()->one('cms.content.about');

?>
<div id="about-us">
    <div class="about-bg"></div>
    <div class="about" itemprop="hasPart" itemscope itemtype="http://schema.org/AboutPage">
        <h2 class="title"><?= $about->title ?></h2>
        <h3 class="excerpt"><?= $about->excerpt ?></h3>
        <div class="text"><?= $about->html ?></div>
    </div>
</div>
