<?php

namespace frontend\controllers;

use cnd\cms\models\activerecords\Category;
use cnd\cms\models\activerecords\Content;
use frontend\models\CareerForm;
use Yii;
use yii\helpers\Json;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use frontend\models\ContactForm;
use Google\Cloud\Dialogflow\V2\QueryInput;
use Google\Cloud\Dialogflow\V2\SessionsClient;
use Google\Cloud\Dialogflow\V2\TextInput;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\web\UploadedFile;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'foreColor' => 0xFFFFFF,
                'backColor' => 0x008ECD,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }
            return $this->redirect(Yii::$app->request->referrer);
        }
        return $this->render('contact');
    }

    public function actionAida()
    {
        Yii::$app->response->format = 'json';
        try {
            $credentials = file_get_contents(Yii::$app->helper->getAssetUrl('@root/client_secret.json'));
            $id = 'codendot-bot';
            $text = Yii::$app->request->post('text');
            $session = Yii::$app->request->post('session');
            // new session
            $sessionsClient = new SessionsClient([
                'credentials' => Json::decode($credentials),
            ]);
            $sessionPath = $sessionsClient->sessionName($id, $session);

            // create text input
            $textInput = new TextInput();
            $textInput->setText($text);
            $textInput->setLanguageCode('en');

            // create query input
            $queryInput = new QueryInput();
            $queryInput->setText($textInput);

            $response = $sessionsClient->detectIntent($sessionPath, $queryInput);
            $sessionsClient->close();
            return Json::decode($response->serializeToJsonString());
        } catch (\Throwable $t) {
            Yii::debug($t, 'Dialog flow V2');
            return $t->getMessage();
        } catch (\Exception $e) {
            Yii::debug($e, 'Dialog flow V2');
            return $e->getMessage();
        }
    }

    private function getCategoriesIds($categoryId)
    {
        if (!is_numeric($categoryId) && !is_null($categoryId)) {
            $categoryId = Yii::$app->cms->getId($categoryId);
        }
        $contentTable = Content::getTableSchema()->name;
        $sql = <<< SQL
    select group_concat(categories) from {$contentTable} where category_id = {$categoryId}
SQL;
        $ids = array_unique(explode(',', Yii::$app->db->createCommand($sql)->queryScalar()));
        return $ids;
    }

    public function actionContents($categoryId, $subCategory = 0, $page = 1, $pageSize = 10)
    {
        Yii::$app->response->format = "json";
        $query = Yii::$app->cms->getContent()->publishedAndHotest()->sort(['position' => SORT_ASC, 'updated_at' => SORT_ASC])->category($categoryId)->query;
        if ($subCategory > 0) {
            $query->andWhere(new Expression('FIND_IN_SET("' . $subCategory . '",categories)>0'));
        }

        $count = $query->count();
        $contents = $query->limit($pageSize)->offset(($page - 1) * $pageSize)->all();

        if (!empty($contents) && is_array($contents)) {
            foreach ($contents as &$content) {
                $content = $content->toArray();
                $content['url'] = Url::to(['/cms/content/index', 'id' => $content['id']], true);
            }
        }

        $ids = $this->getCategoriesIds($categoryId);
        $categories = Category::find()->where(['id' => $ids])->all();
        return [
            "count" => $count,
            "contents" => $contents,
            "categories" => $categories,
        ];
    }

    public function actionTeam()
    {
        return $this->render('team');
    }

    public function actionPartners()
    {
        return $this->render('partners');
    }

    public function actionChat()
    {
        return $this->render('chat');
    }

    public function actionCareer()
    {
        $model = new CareerForm();
        if ($model->load(Yii::$app->request->post())) {
            $model->cv = UploadedFile::getInstance($model, 'cv');
            if ($model->validate() && $model->upload()) {
                if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                    Yii::$app->session->setFlash('success', 'Thank you. We will respond to you as soon as possible.');
                } else {
                    Yii::$app->session->setFlash('error', 'There was an error sending your message.');
                }
            }
        }
        return $this->redirect(Yii::$app->request->referrer);
    }
}
