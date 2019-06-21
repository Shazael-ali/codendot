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
        <div class="grid">
            <?php
            foreach ($portfolio as $item) {
                if (isset($item->images[0]) && isset($item->images[1])) {
                    ob_start();
                    ?>
                    <div class="inner-item">
                        <div class="cover" style="background-image:url(<?= $item->images[0]->url ?>)"></div>
                        <div class="logo portfolio-tilt" style="background-image:url(<?= $item->images[1]->url ?>)"></div>
                        <div class="type"><?= $item->category->name ?></div>
                    </div>
                    <?php
                    $portfolioItem = ob_get_clean();
                    echo $item->url($portfolioItem, ['class' => 'item']);
                }
            }
            $count = count($portfolio);
            $rest = 5 - ($count % 5);
            if ($rest < 5) {
                $colors = ['#008ecd', '#17a95b', '#e49a24', '#ba282e', '#0069aa'];
                for ($i = 0; $i < $rest; $i++) {
                    ?>
                    <div class="item">
                        <div class="inner-item" style="background-color:<?= $colors[$i] ?>"></div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
    <?php
$ready = <<< JS
$('.portfolio-tilt').tilt({
    reset: false
})
JS;
$this->registerJs($ready);
}