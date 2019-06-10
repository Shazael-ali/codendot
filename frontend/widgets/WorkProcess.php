<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/10/2019
 * Time: 3:16 PM
 */

namespace frontend\widgets;


use yii\base\Widget;

class WorkProcess extends Widget
{
    public function run()
    {
        return $this->render('work-process');
    }
}