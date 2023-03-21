<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;
use app\models\Setting;
use yii\helpers\ArrayHelper;

class ProjectsSection extends Widget
{
    private $title;

    public function init()
    {

        parent::init();
        $content = Content::find()->where(['type' => 'default.home'])->one();
        $this->title = $content->attrs['projects_title'];
    }

    public function run()
    {
        return $this->render('projects-section.twig', [
            'title' => $this->title,
        ]);
    }
}
