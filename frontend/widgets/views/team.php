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

use cnd\cms\models\activerecords\Content;
use yii\web\View;

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId('cms.category.team');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

if ($this->beginCache('team-' . $cid, ['dependency' => $dependency])) {

    $team = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($cid)->all();
    if (!empty($team) && is_array($team)) {
        ?>
        <div id="team">
            <div class="big-title">the guys behind the scene!<br><b>Our team</b></div>
            <div class="inner-team">
                <div class="team-scroller">
                    <?php
                    foreach ($team as $employee) {
                        ?>
                        <div class="employee">
                            <div class="inner-employee">
                                <div class="image"
                                     style="background:url(<?= $employee->cover ?>) no-repeat top center; background-size:100% auto;">
                                </div>
                                <div class="info">
                                    <h3 class="name"><span class="middle"><?= $employee->title ?></span></h3>
                                    <h4 class="role"><span class="middle"><?= $employee->attr('role') ?></span></h4>
                                </div>
                            </div>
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
$ready = <<< JS
$('#team .team-scroller').scrollLeft($('#team .team-scroller').scrollLeft());
let flag = 0;
$('#team .employee').on('click', function(){
    if(flag === 0){
        if($(this).hasClass('active')){
            $(this).removeClass('active');
        }else{
            $('#team .employee.active').removeClass('active');
            $(this).addClass('active');
            let offsetLeft = $(this).offset().left;
            let screenWidth = $(window).width();
            console.log(offsetLeft, ':', screenWidth);
            if(offsetLeft + 500 > screenWidth){
                $('#team .team-scroller').animate({scrollLeft: $('#team .team-scroller')[0].scrollLeft + 500},800);
            }
        }
    }
});

$('#team .team-scroller').mousedown(function (event) {
    flag = 0;
  $(this)
      .data('down', true)
      .data('x', event.clientX)
      .data('scrollLeft', this.scrollLeft)
      .addClass("dragging");
  $('#team .team-scroller .employee').css('cursor', 'move');

  return false;
}).mouseup(function (event) {
    if(flag === 1){
        $(this).removeClass("dragging");
    }
    $(this).data('down', false);
    $('#team .team-scroller .employee').css('cursor', 'pointer');
  
}).mousemove(function (event) {
  if ($(this).data('down') == true) {
      flag = 1;
      this.scrollLeft = $(this).data('scrollLeft') + $(this).data('x') - event.clientX;
  }
})/*.mousewheel(function (event, delta) {
  this.scrollLeft -= (delta * 30);
})*/;
$(window).mouseout(function (event) {
if ($('#team .team-scroller').data('down')) {
  try {
      if (event.originalTarget.nodeName == 'BODY' || event.originalTarget.nodeName == 'HTML') {
          $('#team .team-scroller').data('down', false);
      }
  } catch (e) {}
}
});
JS;
$script = <<< JS

JS;
$this->registerJs($ready);
$this->registerJs($script, View::POS_END);

