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
                <video controls autoplay class="video">
                    <source :src="video" type="video/mp4">
                </video>
                <div class="name"><span>{{name}}</span></div>
                <button class="close" @click="minimizeChatWindow">
                    <span class="glyphicon glyphicon-remove"></span>
                </button>
            </div>
            <div class="body" ref="messages">
                <div v-for="(message, index) in messages" :key="'message-'+index"
                     :class="{message:true, aida: message.user === 'aida', client: message.user === 'client'}">
                    <div class="text" v-html="message.text"></div>
                </div>
            </div>
            <div :class="{footer:true,'footer-1':(footerHeight === 1),'footer-2':(footerHeight === 2),'footer-3':(footerHeight === 3),'footer-4':(footerHeight >= 4)}">
                <textarea v-model="question" class="question" placeholder="Type a question" @keydown.enter.exact.prevent @keyup.enter.exact="sendMessage" @keydown.enter.shift.exact="sendMessageNewLine" ref="question" :style="{'line-height':questionLineHeight}"></textarea>
                <button class="send" @click="sendMessage" v-if="question.trim() !== ''">
                    <i class="mdi mdi-send"></i>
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
    $videoUrl = Json::encode(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/images/aida'));
    $ready = <<< JS
aida({
selector: '#aida-widget',
data: {$data}
videoUrl: {$videoUrl}
});
JS;

    $this->registerJs($ready);

    $this->registerJsFile(Yii::$app->helper->getAssetUrl('@npm/vue/dist/vue' . (YII_ENV_DEV? '' : '.min') . '.js'), [
        'depends' => JqueryAsset::className(),
    ]);

    $this->registerJsFile(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/js/aida.js'), [
        'depends' => JqueryAsset::className(),
    ]);
}
