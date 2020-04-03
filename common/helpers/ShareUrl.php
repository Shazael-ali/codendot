<?php
/**
 * Created by PhpStorm.
 * Project: beta.codendot
 * Company: Codendot <https://codendot.com>
 * User: User
 * Date: 4/3/2020
 * Time: 10:02 AM
 */

namespace common\helpers;


use yii\helpers\Url;

class ShareUrl
{
    public static function whatsapp($url, $title)
    {
        return 'https://wa.me/?text=' . $title . ' ' . $url;
    }

    public static function facebook($url)
    {
        return 'https://www.facebook.com/sharer/sharer.php?u=' . $url;
    }

    public static function twitter($url, $title, $hashtag)
    {
        return 'https://twitter.com/share?url=' . $url . '&text=' . $title . '&hashtags=' . $hashtag . ',' . str_replace(' ', '_', $title);
    }

    public static function pinterest($url,$title,$image,$isVideo = false){
        return 'https://pinterest.com/pin/create/bookmarklet/?media='.$image.'&url='.$url.'&is_video='.$isVideo.'&description='.$title;
    }

    public static function linkedin($url, $title){
        return 'https://www.linkedin.com/shareArticle?url='.$url.'&title='.$title;
    }

    public static function buffer($url, $title){
        return 'https://bufferapp.com/add?text='.$title.'&url='.$url;
    }

    public static function tumblr($url, $title, $description = ''){
        return 'https://www.tumblr.com/share/link?url='.$url.'&name='.$title.'&description='.$description;
    }

    public static function reddit($url, $title){
        return 'https://reddit.com/submit?url='.$url.'&title='.$title;
    }

    public static function stumbleUpon($url, $title){
        return 'https://www.stumbleupon.com/submit?url='.$url.'&title='.$title;
    }

    public static function delicious($url, $title,$provider){
        return 'https://delicious.com/save?v=5&provider='.$provider.'&noui&jump=close&url='.$url.'&title='.$title;
    }

    public static function email($url, $subject){
        return 'mailto:?subject='.$subject.'&body=Check out this site: '.$url;
    }
}