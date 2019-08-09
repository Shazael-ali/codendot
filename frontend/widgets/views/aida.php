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
use yii\helpers\Json;
use yii\web\JqueryAsset;
use yii\web\View;

assert($this instanceof View);
assert($this->context instanceof Aida);

$intro = Yii::$app->cms->getContent()->publishedAndHotest()->one('cms.content.aida.intro');
if ($intro) {
    ?>
    <div id="aida-widget">
        <div class="chat-window" v-if="maximized">
            <div class="header">
                <div class="name"><span>{{name}}</span></div>
                <button class="close" @click="minimizeChatWindow">
                    <span class="glyphicon glyphicon-remove"></span>
                </button>
            </div>
            <div class="body" ref="messages">
                <div v-for="(message, index) in messages" :key="'message-'+index"
                     :class="{message:true, aida: message.user === 'aida', client: message.user === 'client'}">
                    <div class="text" v-html="message.text"></div>
                    <span class="date">{{message.date | nicetime}}</span>
                </div>
            </div>
            <div class="footer">
                <textarea v-model="question" class="question" placeholder="Type a question" @keyup.enter="sendMessage" ref="question" :style="{'line-height':questionLineHeight}"></textarea>
                <button class="send" @click="sendMessage">
                    <span class="glyphicon glyphicon-send"></span>
                </button>
            </div>
        </div>
        <div class="chat-button" v-else>
            <div :class="{notice:true, active:showNotice}">
                <button class="close" @click="closeNotice">
                    <span class="glyphicon glyphicon-remove"></span>
                </button>
                <div v-html="intro" @click="maximizeChatWindow"></div>
            </div>
            <div class="button" @click="maximizeChatWindow">
                {{title}}
            </div>
        </div>
    </div>

    <?php
    $data = Json::encode($intro->toArray());
    $ready = <<< JS
aida({
selector: '#aida-widget',
data: {$data}
});
JS;

    $this->registerJs($ready);

    $this->registerJsFile(Yii::$app->helper->getAssetUrl('@npm/vue/dist/vue' . (YII_ENV_DEV ? '' : '.min') . '.js'), [
        'depends' => JqueryAsset::className(),
    ]);

    $this->registerJsFile(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/js/aida.js'), [
        'depends' => JqueryAsset::className(),
    ]);
}
