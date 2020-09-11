<?php

use cnd\cms\models\activerecords\Content;
use frontend\widgets\Heading;
use yii\helpers\Html;

$tableName = Content::getTableSchema()->name;
$id = Yii::$app->cms->getId('cms.content.team.photo');

$dependency = [
    'class' => 'yii\caching\DbDependency',
    'sql' => 'SELECT updated_at FROM ' . $tableName . ' WHERE id = ' . $id,
];
if ($this->beginCache('team-photo-' . $id, ['dependency' => $dependency])) {
    $content = Yii::$app->cms->getContent()->publishedAndHotest()->one($id);
    if ($content) {
?>
        <div class="team-photo" style="--cover: url('<?= $content->cover ?>')">
            <?php
            try {
                echo Heading::widget(['title' => 'The Warriors', 'center' => true]);
            } catch (\Throwable $t) {
            }
            ?>
            <?= Html::a("Meet The Team", ["/site/team"], ['class' => 'show-team-btn']) ?>
        </div>
<?php
    }
    $this->endCache();
}
