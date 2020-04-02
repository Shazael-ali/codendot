<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/10/2019
 * Time: 9:57 AM
 *
 * @var $this View
 */
use cnd\cms\models\activerecords\Content;
use yii\web\View;

$tableName = Content::getTableSchema()->name;

$id = Yii::$app->cms->getId('cms.content.about');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT updated_at FROM '.$tableName.' WHERE id = '.$id,
];

if ($this->beginCache('about-us-'.$id, ['dependency' => $dependency])) {
    $about = Yii::$app->cms->getContent()->publishedAndHotest()->one($id);
    ?>
    <div id="about-us" class="main-section">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="about" itemprop="hasPart" itemscope itemtype="http://schema.org/AboutPage">
                        <h3 class="excerpt"><?= $about->excerpt ?></h3>
                        <div class="text"><?= $about->html ?></div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="video">
                        <!-- 16:9 aspect ratio -->
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item"
                                    src="https://www.youtube.com/embed/Fja2i5GDtmw?autoplay=0&rel=0" frameborder="0"
                                    allowfullscreen title="Mobile App Development Process Flow"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    $this->endCache();
}

