<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/10/2019
 * Time: 3:17 PM
 *
 * @var $this View
 */

use yii\web\View;

?>
<div id="work-process">
    <div class="container">
        <div class="row">
            <div class="big-title">how things work here!<br><b>Our work process</b></div>
            <div class="clear"></div>
            <div class="home-process-box home-research-box col-lg-3 col-sm-12">
                <a href="javascript://">
                    <div class="process-icon">
                        <div class="process-number">1</div>
                    </div>
                    <div class="process-title">Research</div>
                </a>
            </div>
            <div class="home-process-box home-design-box col-lg-3 col-sm-12">
                <a href="javascript://">
                    <div class="process-icon">
                        <div class="process-number">2</div>
                    </div>
                    <div class="process-title">Design</div>
                </a>
            </div>
            <div class="home-process-box home-dev-box col-lg-3 col-sm-12">
                <a href="javascript://">
                    <div class="process-icon">
                        <div class="process-number">3</div>
                    </div>
                    <div class="process-title">Development</div>
                </a>
            </div>
            <div class="home-process-box home-dep-box col-lg-3 col-sm-12">
                <a href="javascript://">
                    <div class="process-icon">
                        <div class="process-number">4</div>
                    </div>
                    <div class="process-title">Deployment</div>
                </a>
            </div>
        </div>
    </div>
</div>
<?php
$ready = <<< JS
$('#work-process .home-process-box').hover(function(){
    $(this).prevAll().addClass("active");
}, function(){
    $(this).prevAll().removeClass("active");
});
JS;
$this->registerJs($ready);

