<?php

/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/1/2019
 * Time: 3:37 PM
 */

use cnd\admin\models\activerecords\Setting;
use frontend\widgets\Aida;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\JqueryAsset;
use yii\web\View;

assert($this instanceof View);
assert($this->context instanceof Aida);

$intro = Yii::$app->cms->getContent()->publishedAndHotest()->one('cms.content.aida.intro');
$aidaCover = Yii::$app->helper->getAssetUrl('@frontend/assets/dist/images/aida/cover.jpg');
if ($intro) {
?>
    <div id="aida-widget">
        <div class="chat-window" v-if="enabled && maximized">
            <div class="header">
                <div class="video-container">
                    <video :src="blinking" class="video-load" controls autoplay muted loop></video>
                    <video :src="bye" class="video-load" controls autoplay muted loop></video>
                    <video :src="seriously" class="video-load" controls autoplay muted loop></video>
                    <video :src="thinking" class="video-load" controls autoplay muted loop></video>
                    <video autoplay muted loop class="video" poster="<?= $aidaCover ?>" ref="aidaVideo" :src="video"></video>
                </div>
                <div class="name"><span>{{name}}</span><span class="typing" v-if="typing"></span></div>
                <button class="live-agent" @click="directOpenTawk">
                    <span class="mdi mdi-face-agent"></span>
                </button>
                <button class="close-window" @click="minimizeChatWindow">
                    <span class="glyphicon glyphicon-remove"></span>
                </button>
            </div>
            <div class="body" ref="messages">
                <div v-for="(message, index) in messages" :key="'message-'+index" :class="{message:true, aida: message.user === 'aida', client: message.user === 'client'}">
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
    $data = Json::encode($intro->toArray());
    $videoUrl = Json::encode(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/images/aida'));
    $remoteUrl = Json::encode(Url::to(['/site/aida']));
    $humanAgentMessage = Json::encode(Setting::get('aida.human.agent.message', 'It seems that our conversation is not progressing as smooth as expected, I prefer to transfer you to our human live agent.'));
    $ready = <<< JS
aida({
    selector: '#aida-widget',
    data: {$data},
    videoUrl: {$videoUrl},
    remoteUrl: {$remoteUrl},
    humanAgentMessage: {$humanAgentMessage}
});
JS;
    $this->registerJs($ready);

    $this->registerJsFile(Yii::$app->helper->getAssetUrl('@npm/vue/dist/vue' . (YII_ENV_DEV ? '' : '.min') . '.js'), [
        'depends' => JqueryAsset::className(),
    ]);

    $this->registerJsFile(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/js/aida.js'), [
        'depends' => JqueryAsset::className(),
    ]);

    Yii::$app->view->on(View::EVENT_BEGIN_BODY, function ($event) {
        ob_start();
    ?>
        <div id="fb-root"></div>
        <div class="fb-customerchat" attribution=setup_tool page_id="315481828524756" theme_color="#008ecd"></div>
        <script>
            window.fbAsyncInit = function() {
                FB.init({
                    // appId: 1652166451469970,
                    xfbml: true,
                    version: 'v8.0'
                });
            };
            (function(d, s, id) {
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id))
                    return;
                js = d.createElement(s);
                js.id = id;
                js.src = "https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js";
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));
        </script>
<?php
        echo ob_get_clean();
        /*$tawkId = Setting::get('tawk.id','55695697f81778866e5ea74e');
        ob_start();
        ?>
        <script defer="defer">
            var $_Tawk_API = {}, $_Tawk_LoadStart = new Date();
            var Tawk_API = Tawk_API || {};
            window.onload = function() {
                Tawk_API.onLoad = function () {
                    aidaApp.closeTawk();
                };
                Tawk_API.onBeforeLoad = function () {
                    aidaApp.closeTawk();
                }
                Tawk_API.onChatStarted = function () {
                    aidaApp.closeTawk();
                }
                Tawk_API.onChatMinimized = function () {
                    aidaApp.closeTawk();
                };
                (function () {
                    var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
                    s1.async = true;
                    s1.src = 'https://embed.tawk.to/<?= $tawkId ?>/default';
                    s1.charset = 'UTF-8';
                    s1.setAttribute('crossorigin', '*');
                    s0.parentNode.insertBefore(s1, s0);
                })();
            };
        </script>
        <?php
        echo ob_get_clean();*/
    });
}
