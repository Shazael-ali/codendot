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

use yii\web\View;

$portfolio = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category('cms.category.portfolio')->all();

if (!empty($portfolio) && is_array($portfolio)) {
    ?>
    <div id="portfolio">
        <div class="big-title">Websites and Apps<br><b>Our projects</b></div>
        <ul class="categories">
            <li class="all">All</li>
        </ul>
        <div class="grid">
            <?php
            foreach ($portfolio as $item) {
                if (isset($item->images[0]) && isset($item->images[1])) {
                    ob_start();
                    ?>
                    <div class="inner-item">
                        <div class="cover" style="background-image:url(<?= $item->images[0]->url ?>)"></div>
                        <div class="logo portfolio-tilt"
                             style="background-image:url(<?= $item->images[1]->url ?>)"></div>
                        <div class="type"><?= $item->category->name ?></div>
                    </div>
                    <?php
                    $portfolioItem = ob_get_clean();
                    echo $item->url($portfolioItem, ['class' => 'item', 'data' => ['category' => str_replace(' ','-',$item->category->name)]]);
                }
            }
            ?>
        </div>
    </div>
    <?php
    $ready = <<< JS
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
$(document).on("click","#portfolio .categories > li", function(){
    $('#portfolio .item[data-category]').hide();
    if($(this).hasClass('all')){
        $('#portfolio .item[data-category]').fadeIn(600);
    }else{
        $('#portfolio .item[data-category='+$(this).data('category')+']').fadeIn(600);
    }
    $('#portfolio .categories > li.active').removeClass('active');
    $(this).addClass('active');
});
$('#portfolio .categories > li:first').trigger('click');
JS;
    $this->registerJs($ready);
}