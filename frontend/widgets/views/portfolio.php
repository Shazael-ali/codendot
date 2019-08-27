<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/10/2019
 * Time: 3:43 PM
 *
 * @var $this View
 */

use cnd\cms\models\activerecords\Content;
use yii\web\JqueryAsset;
use yii\web\View;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId('cms.category.portfolio');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

if ($this->beginCache('portfolio-' . $cid, ['dependency' => $dependency])) {

    $portfolio = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();

    if (!empty($portfolio) && is_array($portfolio)) {
        ?>
        <div id="portfolio">
            <div class="big-title">Websites and Apps<br><b>Our projects</b></div>
            <ul class="categories">
                <li class="all">All</li>
            </ul>
            <div class="grid-outer">
                <div class="grid grid-shuffle">
                    <?php
                    foreach ($portfolio as $item) {
                        if (isset($item->images[0]) && isset($item->images[1])) {
                            ob_start();
                            $ky = str_replace(' ', '-', $item->category->name);
                            ?>
                            <div class="inner-item">
                                <div class="cover" style="background-image:url(<?= $item->images[0]->url ?>)"></div>
                                <div class="logo portfolio-tilt"
                                     style="background-image:url(<?= $item->images[1]->url ?>)"></div>
                                <div class="type"><?= $item->category->name ?></div>
                            </div>
                            <?php
                            $portfolioItem = ob_get_clean();
                            echo $item->url($portfolioItem, ['class' => 'item item-shuffle', 'data' => ['groups' => '["' . $ky . '"]', 'category' => $ky]]);
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php
    }
    $this->endCache();
}
$ready = <<< JS
if($('.portfolio-tilt').length > 0){
    $('.portfolio-tilt').tilt({
        reset: true
    })
    let portfolioItems = $('#portfolio .item[data-category]');
    let portfolioCategories = {};
    let  portfolioCategoriesO = [];
    portfolioItems.each(function(i, el){
        let c = $(el).data('category');
        let n = c.replace(/-/g,' ');
        if(!portfolioCategories[c]){
            portfolioCategories[c] = true;
            portfolioCategoriesO.push(`
                <li class="\${c}" data-category="\${c}">\${n}</li>
            `);
        }
    });
    $('#portfolio .categories').append(portfolioCategoriesO.join(''));
    const shuffleInstance = new Shuffle($('.grid-shuffle')[0], {
        itemSelector: '.item-shuffle',
    });
    $(document).on("click","#portfolio .categories > li", function(){
        if($(this).hasClass('all')){
            shuffleInstance.filter(Shuffle.ALL_ITEMS);
        }else{
            shuffleInstance.filter([$(this).data('category')]);
        }
        $('#portfolio .categories > li.active').removeClass('active');
        $(this).addClass('active');
    });
    $('#portfolio .categories > li:first').trigger('click');
}
JS;
$this->registerJs($ready);
$fileUrl = Yii::$app->helper->getAssetUrl('@frontend/assets/dist/js/shuffle.min.js');
$this->registerJsFile($fileUrl, ['depends' => JqueryAsset::className()]);
