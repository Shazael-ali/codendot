<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/28/2019
 * Time: 2:59 PM
 */

use yii\helpers\Html;
use yii\helpers\Json;

$url = 'https://graph.facebook.com/v3.3/CodenDot/posts';
$data = [
    'access_token' => Yii::$app->params['facebookPageToken'],
    'fields' => 'id,message,story,full_picture,attachments{unshimmed_url}',
    'limit' => Yii::$app->params['facebookPageLimit'],
];
$params = '';
foreach ($data as $key => $value) {
    $params .= $key . '=' . $value . '&';
}
$params = trim($params, '&');

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url . '?' . $params); //Url together with parameters
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); //Return data instead printing directly in Browser
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 7); //Timeout after 7 seconds
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.1)");
curl_setopt($ch, CURLOPT_HEADER, 0);

$result = curl_exec($ch);

$response = null;
if (curl_errno($ch)) {
    Yii::error('Facebook page feeds error :: ' . curl_error($ch), 'application');
} else {
    $response = Json::decode($result);
}

curl_close($ch);
echo Yii::$app->helper->print_r($response);
if($response && isset($response['data'])){
    $list = $response['data'];
    if(!empty($list) && is_array($list)){
        ?>
        <div id="facebook-feeds">
            <div class="big-title">Follow us on facebook<br><b>Latest Feeds</b></div>
            <div class="inner-feeds">
                <?php
                $pattern = '~[a-z]+://\S+~';
                foreach($list as $post){
                    $url = isset($post['attachments']['data'][0]['unshimmed_url'])?$post['attachments']['data'][0]['unshimmed_url']:null;
                    ?>
                    <div class="feed">
                        <div class="inner-feed">
                            <?php
                            if(isset($post['full_picture'])){
                                ?>
                                <div class="cover" style="background-image:url(<?= $post['full_picture'] ?>)"></div>
                                <?php
                            }
                            if(isset($post['story'])){
                                ?>
                                <small class="story"><?= $post['story'] ?></small>
                                <?php
                            }
                            if(isset($post['message'])){
                                ?>
                                <div class="message"><?= $this->context->makeLinksBlank($post['message']) ?></div>
                                <?php
                            }
                            if($url){
                                echo Html::a('Open', $url,['target'=>'_blank','class'=>'link']);
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }
}