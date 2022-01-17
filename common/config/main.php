<?php

use yii\web\Request;
use cnd\core\components\FileDb;

return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'bootstrap' => [
        'cnd\core\Bootstrap',
        'cnd\cms\CommonBootstrap',
        'common\components\Bootstrap',
        [
            'class' => 'cnd\core\BootstrapLanguage',
            'supportedLanguages' => [
                'en' => ['English', 'ltr'],
            ],
        ],
    ],
    'controllerMap' => [
        'conversation' => 'common\controllers\ConversationController',
    ],
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'image' => [
            'class' => 'cnd\core\components\Image',
            'baseUrl' => str_replace(['/backend/web', '/restful/web', '/frontend/web'], '/cnd-static', (new Request())->getBaseUrl())
        ],
        'authentication' => [
            'class' => 'cnd\core\components\Authentication',
        ],
        'cms' => [
            'class' => 'cnd\cms\components\Cms',
            'templates' => [
                'none' => [
                    'title' => 'None',
                    'path' => false,
                ],
                'content' => [
                    'title' => 'Single Content',
                    'path' => '@common/templates/content.php',
                ],
                'article-child' => [
                    'title' => 'Content With Side Menu',
                    'path' => '@common/templates/article-child.php',
                ],
                'solutions' => [
                    'title' => 'Solutions',
                    'path' => '@common/templates/solutions.php',
                ],
                'e-commerce' => [
                    'title' => 'E-Commerce',
                    'path' => '@common/templates/e-commerce.php',
                ],
                'project' => [
                    'title' => 'Project',
                    'path' => '@common/templates/project.php',
                ],
                'career' => [
                    'title' => 'Career',
                    'path' => '@common/templates/career.php',
                ],

                'article' => false,
                'news' => false,
                'event' => false,
                'gallery' => false,
                'contact' => false,
                'static-content' => false,
            ],
            'introsTemplate' => '@common/templates/intros.php',
            'introTemplate' => '@common/templates/intro.php',
            'introCol' => 6,
            'afterContentSave' => function ($models, $isNewRecord) {
                $model = $models['original'];
                $section = $model->section;
                if ($section) {
                    $section = explode('-', $section);
                    if ($section[0] == 'tile' && isset($section[1])) {
                        $id = $section[1];
                        $tile = Tile::findOne($id);
                        if ($tile !== null) {
                            $tile->content_id = $model->id;
                            $tile->save(false);
                        }
                    }
                }
            },
            'beforeContentSave' => function (&$models) {
                $model = &$models['original'];
                $date = strtotime($model->extraGlobal('date'));
                if ($date) {
                    $model->created_at = $date;
                }
            },
            'extraContentFields' => [
                "titleImages" => function ($form, $models, $language) {
                    if ($language == "original") {
                        $extra_global = $models[$language]->extra_global;
                        if (isset($models[$language]->extra_global['titleImages']) && is_array($models[$language]->extra_global['titleImages'])) {
                            $extra_global['titleImages'] = \yii\helpers\Json::encode($extra_global['titleImages']);
                        } else {
                            $extra_global['titleImages'] = null;
                        }
                        $models[$language]->extra_global = $extra_global;
                        return \cnd\filemanager\widgets\MediaInput::widget([
                            'title' => 'Title Images',
                            'model' => $models[$language],
                            'attr' => '[' . $language . ']extra_global[titleImages]',
                            'attrSub' => 'titleImages',
                        ]);
                    }
                    return null;
                },
                "date" => function ($form, $models, $language) {
                    if ($language == "original") {
                        return $form->field($models[$language], '[' . $language . ']extra_global[date]')->dateTimeInput()->label('Creation Date');
                    }
                    return null;
                },
            ],
            'categoryViewContentsQuery' => function ($query, $id, $partial = false) {
                $cms = Yii::$app->cms;
                $sid = Yii::$app->request->get('sid');
                if (!$sid && in_array($id, [$cms->getId('cms.category.encaustic.square'), $cms->getId('cms.category.encaustic.othershapes')])) {
                    $sid = $cms->getId('cms.category.encaustic.sub.traditional');
                }
                if ($sid) {
                    $query->condition('FIND_IN_SET("' . $sid . '",categories)>0');
                }
                return $query;
            }
        ],
        'share' => [
            'class' => 'cnd\share\components\Share',
            'property' => '58c16b1b40bc28001149e758',
        ],
        'setting' => [
            'class' => 'cnd\core\components\Setting',
            'definitions' => [
                'user' => [],
                'page' => [],
                'app' => [],
            ],
        ],
        'helper' => [
            'class' => 'cnd\core\components\Helper',
        ],
        'timezone' => [
            'class' => 'cnd\core\data\TimeZone',
        ],
        'i18n' => array(
            'translations' => array(
                'app*' => array(
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@app/messages',
                ),
            ),
        ),
        'core' => [
            'class' => 'cnd\core\components\Core',
            'emailsTemplates' => [
                'userForgotPassword' => [
                    'title' => 'User Forgot Password',
                    'data' => ['link', 'username'],
                ],
                'userResetPassword' => [
                    'title' => 'User Reset Password',
                    'data' => ['username', 'email', 'password'],
                ],
            ],
        ],
        'notification' => [
            'class' => 'cnd\notification\components\Notification',
            'messageTemplates' => [
                'default' => function ($name, $data) {
                    return '<div class="text-muted">' . $data['message'] . '</div>';
                },
            ],
            'template' => function ($content, $notification, $notificationUser) {
                ob_start(); ?>
    <div class="notification-box notification-box-<?= strtolower($notificationUser->status_label) ?>">
        <div class="notification-header">
            <span class="date"><?= date('l, d F, Y @H:i', strtotime($notificationUser->date)) ?></span>
        </div>
        <div class="notification-body">
            <?= $content ?>
        </div>
    </div>
<?php
                return ob_get_clean();
            },
        ],
        'pushNotification' => [
            'class' => 'cnd\notification\components\PushNotification',
            'androidKey' => 'AIzaSyDWK7LU1teqabSBGE6W1EW1hsay0tvfLQk',
            'iosCertification' => '@webroot/public/ssccprod.pem',
            'iosPassPhrase' => 'pass*123',
            'env' => 'prod',
            'data' => [
                'default' => function ($name, $data) {
                    return [
                        'message' => $data['message'],
                        'name' => $name,
                    ];
                },
            ],
        ],
        'mobileDetect' => [
            'class' => 'common\components\MobileDetect',
        ],
        'intro' => [
            'class' => FileDb::class,
            'extension' => 'json',
            'prefix' => 'intro',
        ],

    ],
];
