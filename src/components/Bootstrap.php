<?php

namespace app\components;

use yii\base\BootstrapInterface;
use yii\web\Controller;
use Yii;

class Bootstrap implements BootstrapInterface
{
    public function bootstrap($app)
    {

        $app->on(Controller::EVENT_BEFORE_ACTION, function ($event) use ($app) {
            /*$app->set('session', [
                'name' => '_session-' . env('APP_ID', 'app') . '-' . tier(),
            ]);*/

            // session()->name = '_session-' . env('APP_ID', 'app') . '-' . tier();



            if (is_array(view()->renderers['twig']) || is_string(view()->renderers['twig'])) {
                view()->renderers['twig'] = Yii::createObject(view()->renderers['twig']);
            }
            $renderer = view()->renderers['twig'] ?? null;
            if ($renderer) {
                $twig = $renderer->twig;
                if ($twig) {
                    $tags = require_once alias('@config/twig-tags.php');
                    foreach ($tags as $className) {
                        $twig->addTokenParser(new $className());
                    }
                }
            }
        });
    }
}
