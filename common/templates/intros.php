<?php

use cnd\admin\models\activerecords\Setting;
use cnd\cms\models\activerecords\Category;
use yii\web\View;

assert($this instanceof View);

$category = Category::find()->where(['id' => Yii::$app->request->get('id')])->one();

if ($category) {
    if ($category->id == Setting::get('cms.category.careers')) {
        echo $this->render('@common/templates/category/careers.php', ['category' => $category, 'models' => $models]);
    }
}
