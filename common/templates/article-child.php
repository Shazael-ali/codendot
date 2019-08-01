<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/26/2019
 * Time: 8:52 AM
 */

use cnd\cms\models\activerecords\Content;
use frontend\widgets\PageHeader;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);

//$subCategoryId = isset($content->categories[0]) && $content->categories[0] ? $content->categories[0] : $content->category_id;
if (isset($content->categories[0]) && $content->categories[0]) {
    $subCategoryId = $content->categories[0];
    $excerpt = $content->excerpt;
} else {
    $selectedId = $content->id;
    $subCategoryId = $content->category_id;
    $primaryContent = Yii::$app->cms->getContent()->condition('FIND_IN_SET("' . $subCategoryId . '",categories)>0')->one();
    $excerpt = $primaryContent->excerpt;
}

if ($subCategoryId) {
    $articles = Yii::$app->cms->getContent()->publishedAndHotest()->category($subCategoryId, true)->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->all();
    if (!empty($articles) && is_array($articles)) {
        $exist = false;
        $index = -1;
        foreach ($articles as $i => $article) {
            if ($article->id === $content->id) {
                $exist = true;
                $index = $i;
                break;
            }
        }
        if (!$exist) {
            $content = $articles[0];
        }
        try {
            echo PageHeader::widget([
                'title' => $content->title,
                'text' => $excerpt,
                'bg' => 'white',
                'border' => 'blue'
            ]);
        } catch (\Throwable $t) {
        }
        ?>
        <div id="article-child">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <div class="article">
                            <picture class="cover">
                                <img src="<?= $content->cover ?>" alt="Flowers" style="width:auto;">
                            </picture>
                            <div class="text">
                                <?= $content->html ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="articles-list">
                            <?php
                            foreach ($articles as $article) {
                                ?>
                                <li <?= $article->id === $content->id ? 'class="active"' : '' ?>>
                                    <?= $article->url($article->title) ?>
                                </li>
                                <?php
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
if (!Yii::$app->mobileDetect->isMobile()) {
    $ready = <<< JS
    $('.articles-list').parent().css('position','static');
    $(window).on('resize',function(){
        $('.articles-list').width($('.articles-list').parent().width());
    }).trigger('resize');
$('.articles-list').affix({
  offset: {
    top: function(){
        return $('.header-wrapper').outerHeight() + $('#page-header').outerHeight();
    }
  }
})
JS;
    $this->registerJs($ready);
}
