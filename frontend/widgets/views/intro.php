<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 3:44 PM
 */

use cnd\cms\models\activerecords\Content;
use yii\helpers\Json;

$tableName = Content::getTableSchema()->name;

$id = Yii::$app->cms->getId('cms.content.intro');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT updated_at FROM ' . $tableName . ' WHERE id = ' . $id,
];

if ($this->beginCache('intro-' . $id, ['dependency' => $dependency])) {

    $intro = Yii::$app->cms->getContent()->publishedAndHotest()->one($id);

    $title = str_replace(['{?}', '\n'], ['<span class="intro-word"></span>', '<br>'], $intro->title);
    $words = Json::encode(explode(PHP_EOL, $intro->excerpt));
    Yii::$app->cache->set('intro-words', $words);
    ?>
    <div id="intro">
        <div class="content">
            <div class="container">
                <h1 class="title"><?= $title ?></h1>
                <div class="text"><?= $intro->html ?></div>
            </div>
        </div>
    </div>

    <?php
    $this->endCache();
}
if(!isset($words)){
    $words = Yii::$app->cache->get('intro-words');
}
    $ready = <<< JS
$(".intro-word").typer({
    strings: {$words},
    typeSpeed: 80,
    backspaceSpeed: 50,
    backspaceDelay: 800,
    repeatDelay: 100,
    repeat: true,
    autoStart: true,
    startDelay: 1000,
});
JS;
    $this->registerJs($ready);

