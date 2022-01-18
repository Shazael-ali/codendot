<?php

namespace frontend\assets;

use Yii;
use yii\web\AssetBundle;

/**
 * Description of BowerAsset
 *
 * @author Jawdat Sobh <jawdat@codendot.com> <jawdat.sobh@gmail.com>
 */
class BowerAsset extends AssetBundle
{

    public $sourcePath = '@bower';
    public $basePath = '@app/assets';

    public $css = [
        //'spectrum/spectrum.css',
        'editor.md/css/editormd.css',
        'editor.md/lib/codemirror/codemirror.min.css',
        'editor.md/lib/codemirror/addon/dialog/dialog.css',
        'editor.md/lib/codemirror/addon/search/matchesonscrollbar.css',
        //'//cdnjs.cloudflare.com/ajax/libs/KaTeX/0.1.1/katex.min.css',
    ];

    public $js = [
        //'spectrum/spectrum.js',
        'editor.md/lib/codemirror/codemirror.min.js',
        'editor.md/lib/codemirror/addons.min.js',
        'editor.md/lib/codemirror/modes.min.js',
        'editor.md/lib/marked.min.js',
        'editor.md/lib/prettify.min.js',
        'editor.md/lib/raphael.min.js',
        'editor.md/lib/underscore.min.js',
        'editor.md/lib/sequence-diagram.min.js',
        'editor.md/lib/flowchart.min.js',
        'editor.md/lib/jquery.flowchart.min.js',
        //'//cdnjs.cloudflare.com/ajax/libs/KaTeX/0.1.1/katex.min.js',
        'editor.md/editormd.min.js',
        'editor.md/languages/en.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
    ];
}
