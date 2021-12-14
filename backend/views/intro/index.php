<?php

/**
 * @var View $index
 * @var FileDb $intro
 */

use yii\web\View;
use cnd\core\components\FileDb;
use yii\helpers\Json;
use yii\helpers\Url;

$this->title = 'Intro Animation';

$intro = Yii::$app->intro;
$introFile = $intro->find('intro');
$filePath = $introFile->filename;
$jsonContent = $introFile->content;
if (!$jsonContent) {
    $jsonContent = file_get_contents(Yii::getAlias('@frontend/web/json/intro.json'));
    $introFile->content = $jsonContent;
}

$url = str_replace(Yii::getAlias('@static'), str_replace('/cnd-admin', '/cnd-static', Url::base(true)), $filePath);
$intro->find('url')->content = ['url' => $url];

$this->registerJsFile('https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js');

?>
<div>
    <!-- Nav tabs -->
    <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active"><a href="#json" aria-controls="json" role="tab" data-toggle="tab">Json
                File</a></li>
        <li role="presentation"><a href="#preview" aria-controls="preview" role="tab" data-toggle="tab">Preview</a></li>
    </ul>

    <!-- Tab panes -->
    <div class="tab-content">
        <div role="tabpanel" class="tab-pane active" id="json">
            <div style="margin: 15px 0;">
                <input type="file" id="json-file-input" accept="application/JSON">
                <div id="loader"></div>
                <div style="margin: 25px 0 0;">
                    <a href="<?= $url ?>" class="btn btn-primary"
                        download="intro_<?= date('Y-m-d_H-i-s') ?>.json">Download
                        Json File</a>
                </div>
            </div>
        </div>
        <div role="tabpanel" class="tab-pane" id="preview">
            <lottie-player src="<?= $url ?>" background="transparent"
                id="lottie-player" speed="1" loop autoplay mode="normal"
                style="margin: 15px auto;width: 60%;position: relative;">
            </lottie-player>
        </div>
    </div>
</div>
<?php
$updateUrl = Json::encode(Url::to(['/intro/update']));
$script = <<< JS
const jsonFileInput = document.getElementById('json-file-input');
jsonFileInput.addEventListener('change', (e) => {
    const file = e.target.files[0]
    if(file){
        const reader = new FileReader();
        reader.onload = (event) => {
            const json = JSON.parse(event.target.result);
            uploadLottieJson(json);
        };
        reader.readAsText(file);
    }
});
function uploadLottieJson(json){
    if(confirm('Are you sure you want to update intro animation content?')){
        $.ajax({
            type: 'post',
            url: {$updateUrl},
            data: { json: JSON.stringify(json) },
            dataType: 'json',
            beforeSend(){
                var loader = document.getElementById('loader');
                loader.innerHTML = '<p>Updating...</p>';
                loader.classList.add('alert');
                loader.classList.add('alert-info');
                loader.style.margin = '25px 0 0';
                loader.style.display = 'block';
            },
            success(response){
                document.getElementById('lottie-player').load(JSON.stringify(json))
                loader.style.display = 'none';
            },
            error(){
                loader.style.display = 'none';
            },
        })
    }
}
JS;
$this->registerJs($script, View::POS_END);
