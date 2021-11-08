<?php

/**
 * Created by PhpStorm.
 * Project: beta.codendot
 * Company: Codendot <https://codendot.com>
 * User: User
 * Date: 3/30/2020
 * Time: 10:14 AM
 */

namespace frontend\widgets;


use yii\base\Widget;

class Heading extends Widget
{
    public $title;
    public $before = false;
    public $after = false;
    public $dark = false;
    public $center = false;
    public $classes = null;

    public function run()
    {
        return $this->render('heading');
    }
}
