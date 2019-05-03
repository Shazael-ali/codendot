<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 5/3/2019
 * Time: 12:15 PM
 */

namespace frontend\assets;

use yii\web\AssetBundle;

class FontAwesomeAsset extends AssetBundle
{
    public $sourcePath = '@vendor/cndprojects/yii2-core/assets';
    public $baseUrl = '@app/assets';
    public $css = [
        'font-awesome/css/font-awesome.css',
    ];
    public $js = [];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}