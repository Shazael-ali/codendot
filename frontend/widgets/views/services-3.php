<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 1:56 PM
 */

$services = Yii::$app->cms->getContent()->publishedAndHotest()->category('cms.category.services')->all();
if (!empty($services) && is_array($services)) {
    ?>
    <div id="services-3">
        <div class="big-title">How can we help you!<br><b>Our Services</b></div>
        <div class="inner-services">
            <?php
            foreach ($services as $service) {
                ?>
                <div class="service">
                    <?php
                    ob_start();
                    ?>
                    <div class="head">
                        <span class="icon" style="background-image:url(<?= $service->cover ?>)"></span>
                        <h2 class="title"><?= $service->title ?></h2>
                    </div>
                    <p class="excerpt">
                        <?= $service->excerpt ?>
                    </p>
                    <?php
                    $serviceContent = ob_get_clean();
                    echo $service->url($serviceContent, ['class' => 'inner-service']);
                    ?>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
    <?php
}
?>