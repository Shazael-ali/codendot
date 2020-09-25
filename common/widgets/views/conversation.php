<?php

use common\widgets\Conversation;
use yii\web\JqueryAsset;
use yii\web\View;

assert($this instanceof View);
assert($this->context instanceof Conversation);

if (YII_ENV_DEV || Yii::$app->request->get('conversation')) {
?>
    <div id="conversation-widget">
        <div class="chat-window" v-if="enabled && maximized">
            <div class="header">
                <div class="name"><span>{{name}}</span><span class="typing" v-if="typing"></span></div>
                <button class="live-agent" @click="switchToAida">
                    <video :src="blinking" class="video-load" controls autoplay muted loop></video>
                </button>
                <button class="close-window" @click="minimizeChatWindow">
                    <span class="glyphicon glyphicon-remove"></span>
                </button>
            </div>
            <div class="body" ref="messages">

            </div>
            <div :class="{footer:true,'footer-1':(footerHeight === 1),'footer-2':(footerHeight === 2),'footer-3':(footerHeight === 3),'footer-4':(footerHeight >= 4)}">
                <textarea v-model="question" class="question" placeholder="Type a question" @keydown.enter.exact.prevent @keyup.enter.exact="sendMessage" @keydown.enter.shift.exact="sendMessageNewLine" ref="question" :style="{'line-height':questionLineHeight}"></textarea>
                <button class="send" @click="sendMessage" v-if="question.trim() !== ''">
                    <i class="mdi mdi-send"></i>
                </button>
            </div>
        </div>
        <div class="chat-button" v-if="enabled && !maximized">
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
}
$ready = <<< JS

JS;
$this->registerJs($ready);
$this->registerJsFile(Yii::$app->helper->getAssetUrl('@npm/vue/dist/vue' . (YII_ENV_DEV ? '' : '.min') . '.js'), [
    'depends' => JqueryAsset::className(),
]);

$this->registerJsFile(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/js/conversation.js'), [
    'depends' => JqueryAsset::className(),
]);
