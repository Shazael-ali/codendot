<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/28/2019
 * Time: 10:27 AM
 */
?>
    <div id="team-parallax">
        <div class="big-title">the guys behind the scene!<br><b>Our team</b></div>
        <div class="inner-team">
            <?php
            for ($i = 0; $i < 13; $i++) {
                ?>
                <div class="employee">
                    <div class="inner-employee team-tilt">
                        <div class="avatar"></div>
                        <h3 class="name">Ayman Alayan</h3>
                        <h4 class="position">Project Manager</h4>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
<?php
$ready = <<< JS
$('.team-tilt').tilt({
    reset: true
})
JS;
$this->registerJs($ready);
