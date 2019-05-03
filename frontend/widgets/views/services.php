<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 4:39 PM
 */

$services = Yii::$app->cms->getContent()->publishedAndHotest()->category('cms.category.services')->all();
$services = array_merge($services, $services, $services, $services, $services, $services);
?>
<div id="services">
    <?php
    if (!empty($services) && is_array($services)) {
        ?>
        <div class="services">
            <?php
            foreach ($services as $i => $service) {
                ?>
                <div class="service <?= $i != 2?'collapse':'expand' ?> ">
                    <span style="background-image:url(<?= $service->cover ?>)" class="icon"></span>
                    <h2 class="title"><?= $service->title ?></h2>
                    <p class="excerpt"><?= $service->excerpt ?></p>
                </div>
                <?php
            }
            ?>
        </div>
        <?php
    }
    ?>
</div>
