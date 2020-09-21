<?php

use frontend\widgets\PageTitle;
use frontend\widgets\Team;

$this->title = 'Our Team';

try {
    echo PageTitle::widget([
        'title' => 'Our Team'
    ]);
} catch (Throwable $t) {
}
try {
    echo Team::widget();
} catch (Throwable $t) {
}
