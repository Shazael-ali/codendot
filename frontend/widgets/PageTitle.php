<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/1/2019
 * Time: 3:37 PM
 */

namespace frontend\widgets;


use yii\base\Widget;

class PageTitle extends Widget
{
    public $title;

    public function run(){
        return $this->render('page-title');
    }
}