<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 3:36 PM
 */

use frontend\widgets\ContactUs;
use frontend\widgets\PageTitle;

$this->title = 'Contact US';

try {
    echo PageTitle::widget([
        'title' => 'Contact US'
    ]);
} catch (Throwable $t) {
}
try {
    echo ContactUs::widget();
} catch (Throwable $t) {
}