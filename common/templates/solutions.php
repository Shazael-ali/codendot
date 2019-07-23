<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/23/2019
 * Time: 3:07 PM
 *
 */

use cnd\cms\models\activerecords\Content;
use frontend\widgets\PageHeader;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);

try {
    echo PageHeader::widget([
        'title' => $content->title,
        'text' => $content->excerpt,
    ]);
} catch (\Throwable $t) {
}