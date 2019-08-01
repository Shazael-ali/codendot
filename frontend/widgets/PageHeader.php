<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/23/2019
 * Time: 3:11 PM
 */

namespace frontend\widgets;


use yii\base\Widget;

class PageHeader extends Widget
{
    public $title;
    public $text;
    public $bg = 'blue';
    public $border = false;

    public function run(){
        return $this->render('page-header');
    }
}