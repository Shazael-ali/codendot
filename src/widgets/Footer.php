<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class Footer extends Widget
{
    private $branches;
    private $socialMedias;
    private $identity;


    public function init()
    {
        parent::init();
    }

    public function run()
    {
        return $this->render('footer.twig', []);
    }
}
