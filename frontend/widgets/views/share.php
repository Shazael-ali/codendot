<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/5/2019
 * Time: 10:43 AM
 */

use frontend\widgets\Share;
use yii\helpers\Html;
use yii\web\View;

assert($this instanceof View);
assert($this->context instanceof Share);

$facebookUrl = 'https://www.facebook.com/sharer/sharer.php?u=' . $this->context->url;
$twitterUrl = 'https://twitter.com/share?url=' . $this->context->url . '&text=' . $this->title . '&hashtags=Codendot,' . str_replace(' ','_',$this->title);
$whatsappUrl = 'https://wa.me/?text=' . $this->title . ' ' . $this->context->url;
$pocketUrl = 'https://getpocket.com/save?url='.$this->context->url.'&title='.$this->title;
$emailUrl = 'mailto:?subject=' . $this->title . '&body=Check out this site: '. $this->context->url;

?>
<ul class="share-widget">
    <li class="facebook">
        <?= Html::a('<i class="fa fa-facebook" aria-hidden="true"></i>', $facebookUrl, ['target' => '_blank']) ?>
    </li>
    <li class="twitter">
        <?= Html::a('<i class="fa fa-twitter" aria-hidden="true"></i>',$twitterUrl,['target'=>'_blank']) ?>
    </li>
    <li class="whatsapp">
        <?= Html::a('<i class="fa fa-whatsapp" aria-hidden="true"></i>', $whatsappUrl, ['target' => '_blank']) ?>
    </li>
    <li class="pocket">
        <?= Html::a('<i class="fa fa-get-pocket" aria-hidden="true"></i>', $pocketUrl, ['target' => '_blank']) ?>
    </li>
    <li class="email">
        <?= Html::a('<i class="fa fa-envelope-o" aria-hidden="true"></i>', $emailUrl, ['target' => '_blank']) ?>
    </li>
</ul>
