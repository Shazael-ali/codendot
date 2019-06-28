<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/28/2019
 * Time: 2:58 PM
 */

namespace frontend\widgets;


use yii\base\Widget;

class FacebookFeeds extends Widget
{
    public function run()
    {
        return $this->render('facebook-feeds');
    }

    function makeLinksBlank($text)
    {
        return preg_replace('/(http[s]{0,1}\:\/\/\S{4,})\s{0,}/ims', '<a href="$1" target="_blank">$1</a> ', $text);
    }
}