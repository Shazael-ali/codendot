<?php

use cnd\cms\models\activerecords\Category;
use cnd\cms\models\activerecords\Content;
use yii\web\View;

assert($this instanceof View);

$this->params['bodyClass'] = 'header-overlap';

$category = Category::find()->where(['id' => Yii::$app->request->get('id')])->one();

if ($category) {
?>
    <div>
        <?= YiI::$app->helper->print_r($models) ?>
    </div>
<?php
}
