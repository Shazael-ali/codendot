<?php
use yii\web\View;
use cnd\admin\models\activerecords\Setting;

Yii::$app->view->on(View::EVENT_BEGIN_BODY, function ($event) {
    $tawkId = Setting::get('tawk.id', '55695697f81778866e5ea74e');
    ob_start(); ?>
<script defer="defer">
    var $_Tawk_API = {},
        $_Tawk_LoadStart = new Date();
    var Tawk_API = Tawk_API || {};
    window.onload = function() {
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/<?= $tawkId ?>/default';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    };
</script>
<?php
        echo ob_get_clean();
});
