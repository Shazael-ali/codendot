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
        'js/splide/css/splide.min.css',
    ];
    public $js = [
        'js/main.js',
        'js/typer.min.js',
        'js/jssor.core.js',
        'js/jssor.utils.js',
        'js/jssor.slider.js',
        'js/tilt.jquery.min.js',
        // 'js/slick/slick.min.js',
        'js/splide/js/splide.min.js',
        // 'js/aida.js',
        'https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
        'yii\bootstrap\BootstrapAsset',
        'yii\bootstrap\BootstrapPluginAsset',
        //'yii\jui\JuiAsset',
    ];

    public function __construct($config = [])
    {
        $this->css[] = 'css/main-' . Yii::$app->language . '.css';
        $this->publishOptions['forceCopy'] = (YII_ENV_DEV || YII_ENV_TEST);
        parent::__construct($config);
    }
}
