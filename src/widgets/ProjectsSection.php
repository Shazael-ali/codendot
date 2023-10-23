<?php

namespace app\widgets;

use app\enums\ContentStatus;
use yii\base\Widget;
use app\models\Content;

class ProjectsSection extends Widget
{

    public function init()
    {
        parent::init();
    }

    public function getProjects()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "projects"',
        ]);

        $content = Content::find()->where(['type' => 'projects', 'status' => ContentStatus::ACTIVE->value])->orderBy(['position' => SORT_ASC])->cache(true, $dependency)->all();
        return $content;
    }

    public function run()
    {
        return $this->render('projects-section.twig', [
            'projects' => $this->getProjects(),
        ]);
    }
}
