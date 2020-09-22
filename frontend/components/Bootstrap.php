<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 4:55 PM
 */

namespace frontend\components;

use cnd\admin\models\activerecords\Setting;
use yii\base\BootstrapInterface;
use cnd\core\admin\MenuManager;
use common\models\Seo;
use yii\web\View;

class Bootstrap implements BootstrapInterface
{
    public function bootstrap($app)
    {
        $app->view->on(View::EVENT_BEGIN_PAGE, function ($event) {
            $view = $event->sender;

            $name = 'xxx';

            $title = null;
            $description = null;
            $keywords = null;

            $seo = Seo::find()->where(['name' => $name])->one();
            if ($seo) {
                $title = $seo->title;
                $description = $seo->description;
                $keywords = $seo->keywords;
            }

            // title
            $titles = [];
            if ($view->title) {
                $titles[] = $view->title;
            }
            if ($title) {
                $titles[] = $title;
            }
            $titles = array_unique(array_map('trim', array_merge($titles, explode(',', Setting::get('seo.title', 'website development Lebanon,mobile apps,applications,ecommerce,chatbot')))));
            $view->registerMetaTag([
                'name' => 'title',
                'content' => implode(', ', $titles),
            ]);

            // description
            $view->registerMetaTag([
                'name' => 'description',
                'content' => $description ?? Setting::get('seo.description', 'Codendot is a web design company located in Lebanon provides ecommerce solutions, website development, customized web solutions, mobile applications, mobile apps, SEO and hosting services'),
            ]);

            // keywords
            $view->registerMetaTag([
                'name' => 'keywords',
                'content' => $keywords ?? Setting::get('seo.keywords', 'web development,mobile apps,ecommerce,mobile app ecommerce,SEO,customized web solutions,hosting,mobile applications,chatbot,graphic design,Lebanon,beirut,uae,dubai,ksa,riyadh'),
            ]);
        });
    }
}
