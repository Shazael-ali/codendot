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
                <div class="service <?= $i != 0?'collapse':'expand' ?> ">
                    <h2 class="section-title">Our Services</h2>
                    <span style="background-image:url(<?= $service->cover ?>)" class="icon"></span>
                    <h2 class="title"><?= $service->title ?></h2>
                    <p class="excerpt"><?= $service->excerpt ?></p>
                    <?php echo $service->url('<i class="fa fa-angle-right" aria-hidden="true"></i>',['class'=>'btn-more pull-right']); ?>
                    <span class="number"><?= str_pad($i+1,2,'0', STR_PAD_LEFT) ?></span>
                </div>
                <?php
            }
            ?>
        </div>
        <?php
    }
    ?>
</div>
<?php
$ready = <<< JS
$('#services .service').on('click', function(){
    $('#services .service.expand').removeClass('expand').addClass('collapse');
    $(this).removeClass('collapse').addClass('expand');
});
JS;
$this->registerJs($ready);

