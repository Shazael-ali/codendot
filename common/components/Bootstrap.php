<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 4:53 PM
 */

namespace common\components;

use common\shortcodes\Div;
use common\shortcodes\ProjectFeature;
use common\shortcodes\ProjectFeatures;
use yii\base\BootstrapInterface;

class Bootstrap implements BootstrapInterface
{
    public function bootstrap($app)
    {
        try {
            $baseUrl = str_replace(['/cnd-admin','/cnd-static'],'', $app->request->getBaseUrl());
            $app->set('urlManagerFrontend', [
                'class' => 'yii\web\urlManager',
                'baseUrl' => (($app->request->serverPort == '443' ? 'https://' : 'http://')  . $app->request->serverName). $baseUrl,
                'enablePrettyUrl' => true,
                'showScriptName' => false,
            ]);

            $app->set('urlManagerBackend', [
                'class' => 'yii\web\urlManager',
                'baseUrl' => (($app->request->serverPort == '443' ? 'https://' : 'http://') . $app->request->serverName) . $baseUrl . '/cnd-admin',
                'enablePrettyUrl' => true,
                'showScriptName' => false,
            ]);

            $app->set('urlManagerStatic', [
                'class' => 'yii\web\urlManager',
                'baseUrl' => (($app->request->serverPort == '443' ? 'https://' : 'http://') . $app->request->serverName) . $baseUrl . '/cnd-static',
                'enablePrettyUrl' => true,
                'showScriptName' => false,
            ]);
        } catch (\Throwable $t) {
        } catch (\Exception $e) {
        }

        \cnd\core\components\ShortCodeProvider::shortcodes([
            'project-features' => ProjectFeatures::className(),
            'project-feature' => ProjectFeature::className(),
            'div' => Div::className(),
        ]);
    }
}