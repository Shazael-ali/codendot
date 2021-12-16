<?php
use frontend\widgets\PageTitle;
use yii\web\JqueryAsset;
use yii\helpers\Json;
use yii\helpers\Url;
use cnd\admin\models\activerecords\Setting;

$this->title = 'Aida Chat';

/*try {
    echo PageTitle::widget([
        'title' => $this->title,
    ]);
} catch (Throwable $t) {
}*/
$intro = Yii::$app->cms->getContent()->publishedAndHotest()->one('cms.content.aida.intro');
$aidaCover = Json::encode(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/images/aida/cover.jpg'));
$data = Json::encode($intro->toArray());
$videoUrl = Json::encode(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/images/aida'));
$remoteUrl = Json::encode(Url::to(['/site/aida']));
$humanAgentMessage = Json::encode(Setting::get('aida.human.agent.message', 'It seems that our conversation is not progressing as smooth as expected, I prefer to transfer you to our human live agent.'));
$ready = <<< JS
createAidaChat({
    id: 'aida-chat',
    intro: {$data},
    videoUrl: {$videoUrl},
    remoteUrl: {$remoteUrl},
    cover: {$aidaCover},
    humanAgentMessage: {$humanAgentMessage},
});
JS;
$this->registerJs($ready);
$this->registerJsFile(Yii::$app->helper->getAssetUrl('@frontend/assets/dist/js/aida-chat.js'), [
    'depends' => JqueryAsset::class,
]);

?>
<div class="aida-chat" id="aida-chat"></div>
