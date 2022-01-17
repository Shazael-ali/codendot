<?php

use cnd\cms\models\activerecords\Content;
use yii\web\View;

assert($this instanceof View);
assert($content instanceof Content);

$this->params['bodyClass'] = 'header-overlap';
