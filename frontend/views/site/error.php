<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use frontend\widgets\ContactUs;
use frontend\widgets\PageTitle;
use yii\helpers\Html;

$this->title = $name;

try {
    echo PageTitle::widget([
        'title' => $name
    ]);
} catch (Throwable $t) {
}
?>
<div class="container">
    <div class="site-error">
        <p class="main-message">
            <?= nl2br(Html::encode($message)) ?>
        </p>

        <p>
            The above error occurred while the Web server was processing your request.
        </p>
        <p>
            Please contact us if you think this is a server error. Thank you.
        </p>

    </div>
</div>
<?php
try {
    echo ContactUs::widget();
} catch (Throwable $t) {
}
?>
