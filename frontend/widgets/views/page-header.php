<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/23/2019
 * Time: 3:12 PM
 */

use frontend\widgets\PageHeader;
use yii\web\View;

assert($this instanceof View);
assert($this->context instanceof PageHeader);

$cls = [];
$cls[] = 'page-header-bg-'.$this->context->bg;
if($this->context->border){
    $cls[] = 'page-header-border page-header-border-'.$this->context->border;
}
?>
<div id="page-header" class="<?= implode(' ', $cls) ?>">
    <div class="container">
        <h1 class="title"><?= $this->context->title ?></h1>
        <p class="text"><?= $this->context->text ?></p>
    </div>
</div>
