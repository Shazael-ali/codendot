<?php

/**
 * Created by PhpStorm.
 * Project: beta.codendot
 * Company: Codendot <https://codendot.com>
 * User: User
 * Date: 3/30/2020
 * Time: 10:10 AM
 */

namespace frontend\widgets;


use yii\base\Widget;

class Projects extends Widget
{

    public $title;
    public $categoryId;
    public $isProducts = false;

    public function run()
    {
        return $this->render('projects');
    }
}
