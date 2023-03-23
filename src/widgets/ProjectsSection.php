<?php

namespace app\widgets;

use yii\base\Widget;
use app\models\Content;

class ProjectsSection extends Widget
{
    private $title;

    public function init()
    {
        parent::init();
    }

    public function run()
    {
        // $dependency = [
        //     'class' => 'yii\caching\DbDependency',
        //     'sql' => 'SELECT updated_at FROM content WHERE type = `default.home`',
        // ];

        // if ($this->beginCache('default.home', ['dependency' => $dependency])) {
        $content = Content::find()->where(['type' => 'default.home'])->one();
        $this->title = $content->attrs['projects_title'];
        return $this->render('projects-section.twig', [
            'title' => $this->title,
        ]);
        // $this->endCache();
        // }
    }
}
