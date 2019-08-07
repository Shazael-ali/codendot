<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 11:09 AM
 */

?>
    <div id="testimonials">
        <div class="big-title-2">What our clients say<br><b>Testimonials</b></div>
        <div class="testimonials-intro">
            <div class="slider">
                <?php
                for ($i = 0; $i < 10; $i++) {
                    ?>
                    <div class="testimonial-client">
                        <blockquote class="text">Peace is not a relationship of nations. It is a condition of mind
                            brought about by a serenity of soul. Peace is not merely the absence of war. It is also a
                            state of mind. Lasting peace can come only to peaceful people.
                        </blockquote>
                        <div class="client">
                            <div class="avatar">
                                <img src="https://gaming-logo-maker.com/wp-content/uploads/2018/11/avatar-maker-minecraft-character-02-300x300.gif" alt="Martin Luther King, Jrd">
                            </div>
                            <div class="info">
                                <h3 class="name">Martin Luther King, Jrd</h3>
                                <h4 class="position">Sales Manager</h4>
                                <h5 class="project">Endolvac</h5>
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
$ready = <<< JS
$('.testimonials-intro .slider').slick({
    dots: false,
    arrows: false,
    infinite: true,
    speed: 300,
    slidesToShow: 1,
    adaptiveHeight: true,
    mobileFirst: true
});
$('.no-fouc').removeClass('no-fouc');
JS;
$this->registerJs($ready);
