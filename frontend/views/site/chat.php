<?php
use frontend\widgets\PageTitle;

$this->title = 'Aida Chat';

try {
    echo PageTitle::widget([
        'title' => $this->title,
    ]);
} catch (Throwable $t) {
}
