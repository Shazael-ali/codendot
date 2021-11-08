<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/10/2019
 * Time: 9:57 AM
 *
 * @var $this View
 */

use cnd\cms\models\activerecords\Content;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

$tableName = Content::getTableSchema()->name;

$id = Yii::$app->cms->getId('cms.content.about');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT updated_at FROM ' . $tableName . ' WHERE id = ' . $id,
];

if ($this->beginCache('about-us-' . $id, ['dependency' => $dependency])) {
    $about = Yii::$app->cms->getContent()->publishedAndHotest()->one($id);
?>
    <div id="about-us" class="main-section">
        <div class="container">
            <div class="row">
                <div class="col-md-7">
                    <div class="about" itemprop="hasPart" itemscope itemtype="http://schema.org/AboutPage">
                        <h1 class="excerpt"><?= preg_replace("/\\\\n/", '<br>', $about->excerpt) ?></h1>
                        <div class="text"><?= str_replace(['<div', 'div>'], ['<p', 'p>'], $about->html) ?></div>
                    </div>
                </div>
                <div class="col-md-5 about-bg" id="about-bg">
                    <lottie-player src="<?= Url::base(true) . '/json/work-process.json' ?>" background="transparent" speed="1" loop autoplay></lottie-player>
                </div>
            </div>
        </div>
    </div>
<?php
    $this->endCache();
}
/**/
/*$json = Json::encode(Url::base(true) . '/json/work-process.json');
$ready = <<< JS
var animation = bodymovin.loadAnimation({
  container: document.getElementById('about-bg'), // Required
  path: {$json}, // Required
  renderer: 'svg/canvas/html', // Required
  loop: true, // Optional
  autoplay: true, // Optional
  name: "Intro", // Name for future reference. Optional.
})
JS;
$this->registerJs($ready);*/
