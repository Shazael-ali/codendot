<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 4:55 PM
 */

namespace backend\components;

use yii\base\BootstrapInterface;
use cnd\core\admin\MenuManager;

class Bootstrap implements BootstrapInterface
{
    public function bootstrap($app)
    {
        try {
            $app->setModule('filemanager', [
                'class' => 'cnd\filemanager\Module',
                'mediaPath' => dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'static' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'media',
                'baseUrl' => $app->urlManagerStatic->baseUrl,
                'webroot' => '@static',
            ]);
        } catch (\Throwable $t) {
        } catch (\Exception $e) {
        }

        $navigator = MenuManager::block('Navigator', 10000);
        $tile = $navigator->Section('CMS', 'fa fa-font');
        $tile->item('Friendly Url', ['/rules/index'], 700);
        $tile->item('SEO', ['/seo/index'], 701);
        $tile->item('Intro Animation', ['/intro/index'], 702);
    }
}
