<?php

/**
 * Created by VSCode.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 19/1/2022
 * Time: 10:49 AM
 */

namespace frontend\widgets;

use frontend\models\CareerForm as ModelsCareerForm;
use yii\base\Widget;

class CareerForm extends Widget
{
    public function run()
    {
        $model = new ModelsCareerForm();
        return $this->render('career-form', ['model' => $model]);
    }
}
