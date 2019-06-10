<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 6/10/2019
 * Time: 4:21 PM
 */

namespace common\models;

use Yii;
use cnd\admin\models\forms\LoginForm as BaseLoginForm;

/**
 * Login form
 */
class LoginForm extends BaseLoginForm{

    public function attributeLabels() {
        $list = parent::attributeLabels();
        $list['rememberMe'] = Yii::t('app','Remember Me');
        return $list;
    }

    public static function loginViaAccessToken($accessToken){
        $user = User::findIdentityByAccessToken($accessToken);
        $login = Yii::$app->user->login($user, 3600 * 24 * 30);
        if(Yii::$app->getModule('system') !== null && Yii::$app->getModule('system')->allowMultiSessions){
            $userAccessId = \cnd\admin\models\activerecords\UserAccess::addAccessToken($user, Yii::$app->session->getId());
            Yii::$app->session->set('userAccessId',$userAccessId);
        }else{
            $userAccessId = \cnd\admin\models\activerecords\UserAccess::overrideAccessToken($user, Yii::$app->session->getId());
            Yii::$app->session->set('userAccessId',$userAccessId);
        }
        return $login;
    }

}
