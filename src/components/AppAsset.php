<?php

namespace app\components;

use yii\web\AssetBundle;

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [];
    public $js = [];
    public $depends = [];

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
        $this->css[] = 'css/' . $mainSuffix . '/main.css?v=' . fileVersion('@webroot/css/' . $mainSuffix . '/main.css');
        $this->js[] = $mode . '/' . $mainSuffix . '.js?v=' . fileVersion('@webroot/' . $mode . '/' . $mainSuffix . '.js');
    }
}
