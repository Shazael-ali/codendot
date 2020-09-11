<?php

use frontend\widgets\PageTitle;
use frontend\widgets\Team;

$this->title = 'Our Geek Crew';

try {
    echo PageTitle::widget([
        'title' => 'Our Geek Crew'
    ]);
} catch (Throwable $t) {
}
try {
    echo Team::widget();
} catch (Throwable $t) {
}
