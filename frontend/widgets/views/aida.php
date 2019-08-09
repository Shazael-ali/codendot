<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/1/2019
 * Time: 3:37 PM
 */

use frontend\widgets\Aida;
use yii\web\JqueryAsset;
use yii\web\View;

assert($this instanceof View);
assert($this->context instanceof Aida);

?>
    <div id="aida-widget">
        <div class="chat-window">
            <div class="header"></div>
            <div class="body"></div>
            <div class="footer"></div>
        </div>
        <div class="chat-button">
            <div class="notice active">
                <button class="close">
                    <span class="glyphicon glyphicon-remove"></span>
                </button>
                <p>Hi there, welcome to Codendot, I am your virtual assistant; I am here to help you answer your questions about codendot services.</p>
                <p>Just ask and I will do my best to answer. How can I help you?</p>
            </div>
            <div class="button">
                Ask Our Chatbot
            </div>
        </div>
    </div>

<?php

$this->registerJsFile(Yii::$app->helper->getAssetUrl('@npm/vue/dist/vue' . (YII_ENV_DEV ? '' : '.min') . '.js'), [
    'depends' => JqueryAsset::className(),
]);

$this->registerJsFile(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/js/aida.js'), [
    'depends' => JqueryAsset::className(),
]);
