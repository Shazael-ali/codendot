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
use common\components\MobileDetect;
use cnd\admin\models\activerecords\Setting;

$detector = new MobileDetect();

$url = Yii::$app->intro->find('url-desktop')->content['url'];
if ($detector->isMobile()) {
    $url = Yii::$app->intro->find('url-mobile')->content['url'];
}

$link = Setting::get('intro.url', Url::to(['/site/contact'], true));

?>
<div class="intro main-section intro-section" id="intro">
    <a href="<?= $link ?>">
        <lottie-player src="<?= $url ?>" background="transparent"
            speed="1" loop autoplay></lottie-player>
    </a>
</div>
<?php
$ready = <<< JS
$('.intro-section').bind('contextmenu',function() { return false; });
JS;
$this->registerJs($ready);
