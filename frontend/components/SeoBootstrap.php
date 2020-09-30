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
use common\models\Seo;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;

class SeoBootstrap implements BootstrapInterface
{
    public function bootstrap($app)
    {
        $app->view->on(View::EVENT_BEGIN_PAGE, function ($event) use ($app) {
            /**
             * @var $view View
             */
            $view = $event->sender;

            $params = $app->request->get();
            ksort($params);
            $urlData = [
                'route' => $app->controller->route,
                'params' => $params,
            ];
            $pageId = md5(Json::encode($urlData));

            $app->params['page-id'] = $pageId;
            $view->registerMetaTag([
                'name' => 'page-id',
                'content' => $pageId,
            ]);

            $title = null;
            $description = null;
            $keywords = null;

            $seo = Seo::find()->where(['code' => $pageId])->one();
            if ($seo) {
                $title = $seo->title;
                $description = $seo->description;
                $keywords = $seo->keywords;
                $app->params['page-seo'] = $seo;
            }

            // title
            $titles = [];
            /* if ($view->title) {
                $titles = array_merge($titles, explode(',', $view->title));
            } */
            if ($title) {
                $titles = array_merge($titles, explode(',', $title));
            }
            $titles =
                array_merge($titles, explode(',', Setting::get('seo.title', 'website development Lebanon,mobile apps,applications,ecommerce,chatbot')));
            $view->registerMetaTag([
                'name' => 'title',
                'content' => implode(',', array_unique(array_map('trim', $titles))),
            ]);

            // description
            $description = $description ? $description : Setting::get('seo.description', 'Codendot is a web design company located in Lebanon provides ecommerce solutions, website development, customized web solutions, mobile applications, mobile apps, SEO and hosting services');
            $view->registerMetaTag([
                'name' => 'description',
                'content' => $description,
            ]);

            // keywords
            $keys = [];
            if ($keywords) {
                $keys = array_merge($keys, explode(',', $keywords));
            } else {
                $keys = array_merge($keys, explode(',', Setting::get('seo.keywords', 'web development,mobile apps,ecommerce,mobile app ecommerce,SEO,customized web solutions,hosting,mobile applications,chatbot,graphic design,Lebanon,beirut,uae,dubai,ksa,riyadh')));
            }
            $view->registerMetaTag([
                'name' => 'keywords',
                'content' => implode(',', array_unique(array_map('trim', $keys))),
            ]);

            // json-ld
            $app->jsonld->block(function ($jsonld) use ($view, $description) {
                $jsonld->type('WebSite')
                    ->add('name', 'Codendot')
                    ->add('description', 'https://codendot.com');
            });
            $app->jsonld->block(function ($jsonld) use ($view, $description) {
                $jsonld->type('WebPage')
                    ->add('name', $view->title)
                    ->add('description', $description);
            });

            $logo = $app->helper->getAssetUrl('@frontend/assets/dist/images/logo.png');

            // twitter
            $view->registerMetaTag([
                'name' => 'twitter:card',
                'content' => 'summary_large_image',
            ]);
            $view->registerMetaTag([
                'name' => 'twitter:description',
                'content' => $description,
            ]);
            $view->registerMetaTag([
                'name' => 'twitter:image',
                'content' => $logo,
            ]);
            $view->registerMetaTag([
                'name' => 'twitter:site',
                'content' => 'Codendot',
            ]);
            $view->registerMetaTag([
                'name' => 'twitter:title',
                'content' => implode(', ', array_unique(array_map('trim', $titles))),
            ]);
            $view->registerMetaTag([
                'name' => 'twitter:type',
                'content' => 'website',
            ]);
            $view->registerMetaTag([
                'name' => 'twitter:url',
                'content' => Url::canonical(),
            ]);

            // facebook
            $view->registerMetaTag([
                'property' => 'og:description',
                'content' => $description,
            ]);
            $view->registerMetaTag([
                'property' => 'og:image',
                'content' => $logo,
            ]);
            $view->registerMetaTag([
                'property' => 'og:locale',
                'content' => 'en',
            ]);
            $view->registerMetaTag([
                'property' => 'og:site_name',
                'content' => 'Codendot',
            ]);
            $view->registerMetaTag([
                'property' => 'og:title',
                'content' => implode(', ', array_unique(array_map('trim', $titles))),
            ]);
            $view->registerMetaTag([
                'property' => 'og:type',
                'content' => 'website',
            ]);
            $view->registerMetaTag([
                'property' => 'og:updated_time',
                'content' => date('d M. Y H:i:s'),
            ]);
        });
    }
}
