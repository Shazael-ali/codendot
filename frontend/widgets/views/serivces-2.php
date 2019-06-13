<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/10/2019
 * Time: 10:42 AM
 *
 * @var $this View
 */

use yii\web\View;

$servicesList = Yii::$app->cms->getContent()->publishedAndHotest()->category('cms.category.services')->all();
$services = [];
$count = 6;
for ($i = 0; $i < $count; $i++) {
    $services[] = $servicesList;
}
$services = call_user_func_array('array_merge', $services);
?>
    <div id="services-2">
        <?php
        if (!empty($services) && is_array($services)) {
            ?>
            <div class="container">
                <div class="services">
                    <div class="inner-list">
                        <?php
                        foreach ($services as $i => $service) {
                            ob_start();
                            ?>
                            <span class="icon">
                                <span class="inner-icon" style="background-image:url(<?= $service->cover ?>)"></span>
                            </span>
                            <h2 class="title"><?= $service->title ?></h2>
                            <p class="excerpt">
                                <?= $service->excerpt ?>
                            </p>
                            <?php
                            $serviceContent = ob_get_clean();
                            echo $service->url($serviceContent, ['class' => 'service']);
                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
<?php
$count = 22 + (13 * count($services));
$css = <<< CSS
#services-2 .services .inner-list {
    transform: skewX(15deg) translateX({$count}px) !important;
}
@media only screen and (min-width: 320px) and (max-width: 767px) {
    #services-2 .services .inner-list {
        transform: skewX(0) translateX(0) !important;
    }
}
CSS;
$this->registerCss($css);
