<?php

namespace app\modules\api;

use yii\base\Module;
use yii\web\Response;

class Api extends Module
{
    public $tier = 'frontend';

    public function init()
    {
        parent::init();

        $this->controllerNamespace = 'app\modules\api\\' . $this->tier . '\\controllers';

        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400'); // cache for 1 day
            header('Access-Control-Expose-Headers: X-Pagination-Current-Page, X-Pagination-Total-Count, X-Pagination-Per-Page, X-Pagination-Page-Count');
        }

        // Access-Control headers are received during OPTIONS requests
        if ('OPTIONS' == $_SERVER['REQUEST_METHOD']) {
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD'])) {
                header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
            }

            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS'])) {
                header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
            }

            exit(0);
        }

        user()->enableSession = false;

        \Yii::configure($this, [
            'as contentNegotiator' => [
                'class' => 'yii\filters\ContentNegotiator',
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
        ]);

        \Yii::configure(session(), [
            'name' => '_session-' . env('APP_ID', 'app') . '-' . $this->tier,
        ]);
        \Yii::configure(user(), [
            'identityCookie' => [
                'name' => '_identity-' . env('APP_ID', 'app') . '-' . $this->tier, 'httpOnly' => true
            ],
        ]);


        \Yii::configure(request(), [
            'enableCsrfValidation' => false,
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ]);

        \Yii::configure(response(), [
            'charset' => 'UTF-8',
            'on beforeSend' => function ($event) {
                /**
                 * @var $event \common\inherits\base\Event
                 * @var $response \common\inherits\web\Response
                 */
                $response = $event->sender;
                if ($response->data !== null && isset($response->data['stack-trace']) && $response->data['status'] != '200' && isset($response->data['name'])) {
                    $key = $response->data['status'];
                    if (!$key) {
                        $key = "500";
                    }
                    error($response->data['name'], [$key => [$response->data['message']]], false);
                }
            },
        ]);
    }
}
