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
use yii\helpers\Url;

?>
<div class="intro main-section intro-section" id="intro">
    <lottie-player src="<?= Url::base(true) . '/json/intro.json' ?>" background="transparent" speed="1" loop autoplay></lottie-player>
</div>
<?php
/*
?>
<div class="intro main-section intro-section" id="intro">
    <video autoplay muted loop>
        <source src="videos/intro.mp4" type="video/mp4">
    </video>
</div>
<?php
*/
// $json = Json::encode(Url::base(true) . '/json/intro.json');
$ready = <<< JS
$('.intro-section').bind('contextmenu',function() { return false; });
JS;
$this->registerJs($ready);
