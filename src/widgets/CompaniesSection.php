<?php

namespace app\widgets;

use yii\base\Widget;


class CompaniesSection extends Widget
{
    public $default;

    public function init()
    {
        parent::init();
    }

    public function run()
    {
        return $this->render('companies-section.twig', [
            'default' => $this->default,
        ]);
    }
}
