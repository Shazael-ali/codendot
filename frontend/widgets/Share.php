<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/5/2019
 * Time: 10:43 AM
 */

namespace frontend\widgets;


use yii\base\Widget;
use yii\helpers\Url;

class Share extends Widget
{
    public $url = null;

    public function run(){
        if(!$this->url){
            $this->url = Url::canonical();
        }
        $this->url = urlencode($this->url);
        return $this->render('share');
    }
}