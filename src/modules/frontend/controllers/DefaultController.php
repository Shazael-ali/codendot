<?php

namespace app\modules\frontend\controllers;

use app\components\inherits\web\Controller;
use app\enums\ContentStatus;
use app\enums\SettingType;
use app\models\Content;
use app\models\Seo;
use app\models\Setting;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

class DefaultController extends Controller
{

    public function actionIndex()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.home"',
        ]);

        $default = Content::find()->where(['type' => 'default.home', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render('home.twig', [
            'default' => $default
        ]);
    }

    public function actionBlogs()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.blog"',
        ]);

        $default = Content::find()->where(['type' => 'default.blog', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();
        $featured = Content::find()->where(['type' => 'blogs', 'status' => ContentStatus::ACTIVE->value, 'JSON_EXTRACT(content.attrs, \'$.featured\')' => "1"])->one();

        return $this->render('blogs.twig', [
            'default' => $default,
            'featured' => $featured
        ]);
    }


    public function actionAbout()
    {
        $dependency1 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.about"',
        ]);
        $dependency2 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.procedure"',
        ]);
        $dependency3 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `setting` WHERE `name` LIKE "website.counters%"',
        ]);

        $default = Content::find()->where(['type' => 'default.about', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency1)->one();
        $procedure = Content::find()->where(['type' => 'default.procedure', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency2)->one();
        $settings = ArrayHelper::map(Setting::find()->where(new Expression('name like :startWith', [":startWith" => "website.counters%"]))->andWhere(['type' => SettingType::SYSTEM->value])->cache(true, $dependency3)->all(), 'name', 'value');

        return $this->render('about.twig', [
            'default' => $default,
            'settings' => $settings,
            'procedure' => $procedure
        ]);
    }

    // public function actionTeam()
    // {
    //     $teamDep = createObject([
    //         'class' => 'yii\caching\DbDependency',
    //         'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type`="team"',
    //     ]);

    //     $team = Content::find()->where(['type' => 'team', 'status' => ContentStatus::ACTIVE->value])->orderBy(['position' => SORT_ASC, 'id' => SORT_DESC])->cache(true, $teamDep)->all();

    //     return $this->render('team.twig', [
    //         'team' => $team
    //     ]);
    // }

    public function actionCareers()
    {
        $careersDep = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type`="careers"',
        ]);

        $careers = Content::find()->where(['type' => 'careers', 'status' => ContentStatus::ACTIVE->value])->orderBy(['position' => SORT_ASC, 'id' => SORT_DESC])->cache(true, $careersDep)->all();

        return $this->render('careers.twig', [
            'careers' => $careers
        ]);
    }

    public function actionContact()
    {
        return $this->render('contact.twig');
    }

    public function actionServices()
    {
        $dependency1 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.services"',
        ]);
        $dependency2 = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM `content` WHERE `type` = "global-services"',
        ]);

        $default = Content::find()->where(['type' => 'default.services', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency1)->one();
        $services = Content::find()->where(['type' => 'global-services', 'status' => ContentStatus::ACTIVE->value])->orderBy(['position' => SORT_ASC])->cache(true, $dependency2)->all();

        return $this->render('services.twig', [
            'default' => $default,
            'services' => $services
        ]);
    }

    public function actionContent($slug)
    {
        $seo = Seo::find()->where(['slug' => $slug])->one();
        $target = $seo->target;
        $id = explode(':', $target)[1];

        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `id` =' . $id,
        ]);

        $content = Content::find()->where(['id' => $id, 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render('content.twig', [
            'content' => $content
        ]);
    }

    // public function beforeAction($action)
    // {
    //     if (in_array($action->id, ['login', 'logout'])) {
    //         $this->enableCsrfValidation = false;
    //     }
    //     return parent::beforeAction($action);
    // }

    // public function actionIndex()
    // {
    // if (isAuth()) {
    // return $this->redirect(['/frontend/panel/index']);
    // }
    // return $this->redirect(['login']);
    // }

    // public function actionLogin()
    // {
    //     if (isAuth()) {
    //         return $this->redirect(['/frontend/panel/index']);
    //     }

    //     if (isPost()) {
    //         $redirectUrl = login(['/frontend/panel/index']);
    //         if ($redirectUrl) {
    //             return $this->redirect($redirectUrl);
    //         }
    //         flash("error", "Login Failed!");
    //         return $this->redirect(['/frontend/default/login']);
    //     }
    //     return $this->render('login.twig');
    // }

    // public function actionLogout()
    // {
    //     logout();
    //     return $this->redirect(['/frontend/default/login']);
    // }
}
