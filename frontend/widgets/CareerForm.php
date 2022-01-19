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

    public $model;

    public function run()
    {
        $model = new ModelsCareerForm();
        $model->careerId = $this->model->id;
        $model->careerTitle = $this->model->title;
        return $this->render('career-form', ['model' => $model]);
    }
}
