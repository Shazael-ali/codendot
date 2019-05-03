<?php

namespace frontend\assets;

use Yii;
use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $sourcePath = '@frontend/assets/dist';
    public $basePath = '@app/assets';
    public $css = [

    ];
    public $js = [
        'js/main.js',
        'js/typer.min.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
    ];

    public function __construct($config = [])
    {
        $this->css[] = 'css/main-' . Yii::$app->language . '.css';
        $this->publishOptions['forceCopy'] = (YII_ENV_DEV || YII_ENV_TEST);
        parent::__construct($config);
    }
}
