<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/12/2019
 * Time: 1:52 PM
 *
 * @var $this View
 */

use cnd\cms\models\activerecords\Content;
use yii\helpers\Url;
use yii\web\View;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId('cms.category.clients');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

if ($this->beginCache('clients-' . $cid, ['dependency' => $dependency])) {

    $clients = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
    if (!empty($clients) && is_array($clients)) {
        ?>
        <div id="clients">
            <div class="big-title">Who Trust us<br><b>Our clients</b></div>
            <div id="clients_slider_container">

                <!-- Loading Screen -->
                <div u="loading" class="loading">
                    <div style="filter: alpha(opacity=70); opacity:0.7; position: absolute; display: block;	background-color: #000; top: 0px; left: 0px;width: 100%;height:100%;"></div>
                    <div style="position: absolute; display: block; background: url(<?php echo Url::base(true); ?>/public/images/loading.gif) no-repeat center center; top: 0px; left: 0px;width: 100%;height:100%;"></div>
                </div>

                <!-- Slides Container -->
                <div u="slides"
                     class="slides">
                    <?php
                    foreach ($clients as $client) {
                        ?>
                        <div class="client-box">
                            <a href="#" data-toggle="tooltip" data-placement="bottom" title="<?= $client->title ?>">
                                <img src="<?= $client->cover ?>"
                                     alt="<?= $client->title ?>"/>
                                <span class="name"><?= $client->title ?></span>
                            </a>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php
    }
    $this->endCache();
}
if (!Yii::$app->mobileDetect->isMobile()) {
    $ready = <<< JS
if($('#clients_slider_container').length > 0){
    var options = {
        \$AutoPlay: false,                                    
        \$AutoPlaySteps: 5,
        \$AutoPlayInterval: 2000, 
        \$PauseOnHover: 1,
        \$ArrowKeyNavigation: true,
        \$SlideDuration: 300,
        \$MinDragOffsetToSlide: 20,
        \$SlideWidth: $('#clients_slider_container').width() / 5,
        \$SlideSpacing: 0,
        \$DisplayPieces: 5,
        \$ParkingPosition: 0,
        \$UISearchMode: 1,
        \$PlayOrientation: 1,
        \$DragOrientation: 1
    };
    
    var jssor_slider1 = new \$JssorSlider$("clients_slider_container", options);
    
    //responsive code begin
    //you can remove responsive code if you don't want the slider scales while window resizes
    function ScaleSlider() {
        var bodyWidth = document.body.clientWidth;
        if (bodyWidth)
            jssor_slider1.\$SetScaleWidth(Math.min(bodyWidth, 1170));
        else
            window.setTimeout(ScaleSlider, 30);
    }
    
    ScaleSlider();
    
    if (!navigator.userAgent.match(/(iPhone|iPod|iPad|BlackBerry|IEMobile)/)) {
        $(window).bind('resize', ScaleSlider);
    }
    
    setTimeout(function(){
        $('#clients_slider_container [data-toggle="tooltip"]').tooltip();
    },500);
}
JS;


    $script = <<< JS

JS;
    $this->registerJs($ready);
    $this->registerJs($script, View::POS_END);
}


