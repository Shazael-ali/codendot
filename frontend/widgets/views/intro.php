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
    <a href="<?= Url::to(['/site/contact']) ?>">
        <lottie-player
            src="<?= Yii::$app->intro->find('url')->content['url'] ?>"
            background="transparent" speed="1" loop autoplay></lottie-player>
    </a>
</div>
<?php
$ready = <<< JS
$('.intro-section').bind('contextmenu',function() { return false; });
JS;
$this->registerJs($ready);
