<?php

/**
 * Created by PhpStorm.
 * Project: beta.codendot
 * Company: Codendot <https://codendot.com>
 * User: User
 * Date: 3/30/2020
 * Time: 10:14 AM
 */

?>
<div class="heading<?= $this->context->dark ? ' dark' : '' ?><?= $this->context->center ? ' center' : '' ?> <?= $this->context->classes ?>">
    <?php
    if ($this->context->before) {
    ?>
        <div class="before"><?= $this->context->before ?></div>
    <?php
    }
    ?>
    <div class="title"><?= $this->context->title ?></div>
    <?php
    if ($this->context->after) {
    ?>
        <div class="after"><?= $this->context->after ?></div>
    <?php
    }
    ?>
</div>
