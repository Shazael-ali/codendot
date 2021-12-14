<?php
use cnd\cms\models\activerecords\Content;
use frontend\widgets\PageTitle;

$this->title = 'Partners';

try {
    echo PageTitle::widget([
        'title' => $this->title,
    ]);
} catch (Throwable $t) {
}

$tableName = Content::getTableSchema()->name;

$cid = Yii::$app->cms->getId('cms.category.partners');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT MAX(updated_at) FROM ' . $tableName . ' WHERE (category_id = ' . $cid . ' OR FIND_IN_SET("' . $cid . '",categories)>0) AND status in (' . Content::STATUS_PUBLISH . ',' . Content::STATUS_HOT . ')',
];

$partners = Yii::$app->cache->get('partners');
if ($this->beginCache('partners-' . $cid, ['dependency' => $dependency])) {
    $partners = Yii::$app->cms->getContent()->publishedAndHotest()->category($cid)->sort(['position' => SORT_ASC, 'id' => SORT_ASC])->all();
    Yii::$app->cache->set('partners', $partners);
    if (!empty($partners) && is_array($partners)) {
        ?>
<div id="partners">
    <div class="container">
        <div class="partners">
            <?php
                foreach ($partners as $partner) {
                    ?>
            <a href="<?= $partner->attr('Url') ?>"
                target="_blank" class="partner"
                style="--image:url(<?= $partner->cover ?>)">
                <span><?= $partner->excerpt ?></span>
            </a>
            <?php
                } ?>
        </div>
    </div>
</div>
<?php
    }
    $this->endCache();
}
