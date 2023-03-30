<?php

namespace app\components;

use yii\web\AssetBundle;
use yii\helpers\Url;

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [];
    public $js = [];
    public $depends = [];
    public $cssOptions = ['rel' => "stylesheet preload", 'as' => 'style'];

    public function init()
    {
        parent::init();
        $mainSuffix = match (tier()['id']) {
            'frontend' => 'frontend',
            'admin' => 'admin',
        };
        $mode = match (envName()) {
            'dev' => 'development',
            'prod' => 'production',
        };

        $this->jsOptions = ['async' => true, 'defer' => true, 'type' => 'module',];
        // $this->css[] = 'css/' . $mainSuffix . '/main.css?v=' . fileVersion('@webroot/css/' . $mainSuffix . '/main.css');
        $this->js[] = $mode . '/' . $mainSuffix . '.js?v=' . fileVersion('@webroot/' . $mode . '/' . $mainSuffix . '.js');

        /* <link rel="preload" href="<?= Url::base(true) . '/css/main.css' ?>?v=1" as="style" onload="this.onload=null;this.rel='stylesheet'">*/

        view()->registerLinkTag([
            'rel' => 'preload',
            'href' => Url::base(true) . '/css/' . $mainSuffix . '/main.css?v=' . fileVersion('@webroot/css/' . $mainSuffix . '/main.css'),
            'as' => 'style',
            'onload' => "this.onload=null;this.rel='stylesheet';document.getElementById('coverage')?.remove()",
        ]);
    }
}
