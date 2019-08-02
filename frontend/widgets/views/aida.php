<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/1/2019
 * Time: 3:37 PM
 */

use frontend\widgets\Aida;
use yii\web\View;

assert($this instanceof View);
assert($this->context instanceof Aida);

?>
<div id="aida-widget">
    Aida Widget
</div>
