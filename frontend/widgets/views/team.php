<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/11/2019
 * Time: 8:10 AM
 *
 * @var $this View
 */

use yii\helpers\Url;
use yii\web\View;

?>
    <div id="team">
        <div class="big-title">the guys behind the scene!<br><b>Our team</b></div>
        <div class="inner-team">
            <div class="team-scroller">
                <?php
                for ($i = 0; $i < 25; $i++) {
                    ?>
                    <div class="employee">
                        <div class="inner-employee">
                            <div class="image">
                                <span class="test"><?= $i + 1 ?></span>
                                <img src="<?= Url::base(true) ?>/cnd-static/public/media/team/man-standing.png">
                            </div>
                            <div class="info">
                                <h3 class="name"><span class="middle">Johny English</span></h3>
                                <h4 class="role"><span class="middle">Web Developer</span></h4>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            <a href="javascript://" class="btn-prev">
                <i class="fa fa-arrow-left"></i>
            </a>
            <a href="javascript://" class="btn-next">
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
<?php
$ready = <<< JS
$('#team .team-scroller').scrollLeft(0);
$(document).on('click', '#team .employee', function(){
    if($(this).hasClass('active')){
        $(this).removeClass('active');
    }else{
        $('#team .employee.active').removeClass('active');
        $(this).addClass('active');
    }
});
$(document).on('click','#team .btn-prev', function(){
    teamPrev();
});
$(document).on('click', '#team .btn-next', function(){
    teamNext();
});
JS;
$script = <<< JS
function teamPrev(){
    scrollTeam(false);
}
function teamNext(){
    scrollTeam(true);
}
function scrollTeam(toNext){
    let container = $('#team .team-scroller');
    let width = container.get(0).scrollWidth;
    let viewWidth = $(window).width();
    let x = container.scrollLeft();
    if(toNext){
        let half = null;
        if(viewWidth + x >= width){
            half = container.find('.employee:visible');
            half = half.slice(0, Math.floor(half.length/2));
            half.each(function(index, item){
                let clone = $(item).clone();
                container.find('.employee:last').after(clone);
            });
            x = container.scrollLeft();
        }
        container.animate({scrollLeft: viewWidth + x}, 800);
        if(half){
            setTimeout(function(){
                half.each(function(index, item){
                    $(item).remove();
                });
            }, 800);
        }
    }else{
        let half = null;
        if(x <= 0){
            half = container.find('.employee:visible');
            half = half.slice(Math.floor(half.length/2) - 1, half.length);
            half.each(function(index, item){
                let clone = $(item).clone();
                container.find('.employee:first').before(clone);
            });
            x = container.scrollLeft();
        }
        container.animate({scrollLeft: -1 * (viewWidth - x)}, 800);
        if(half){
            setTimeout(function(){
                half.each(function(index, item){
                    $(item).remove();
                });
            }, 800);
        }
    }
}
JS;
$this->registerJs($ready);
$this->registerJs($script, View::POS_END);

