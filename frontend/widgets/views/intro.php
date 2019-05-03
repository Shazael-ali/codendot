<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 3:44 PM
 */

use yii\helpers\Json;

$intro = Yii::$app->cms->getContent()->publishedAndHotest()->one('cms.content.intro');

$title = str_replace(['{?}', '\n'], ['<span class="intro-word"></span>', '<br>'], $intro->title);
$words = Json::encode(explode(PHP_EOL, $intro->excerpt));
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

