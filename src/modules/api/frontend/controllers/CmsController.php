<?php

namespace app\modules\api\frontend\controllers;

use app\components\inherits\rest\Controller;
use app\enums\ContentStatus;
use app\models\Content;
use app\models\Setting;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

class CmsController extends Controller
{
    public function actionContent($id)
    {
        if (is_string($id)) {
            $id = Setting::reference($id)?->value ?? $id;
        }

        return Content::find()->where(['content.id' => $id, 'content_local.language' => language()])->joinWith(['local'], false, 'INNER JOIN')->one()?->toArray([], ['local'], true) ?? null;
    }

    public function actionContents($type)
    {
        $query = Content::find()->where(['content.type' => $type, 'content_local.language' => language()])->joinWith(['local'], false, 'INNER JOIN')->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_ASC]);

        return \createObject([
            'class' => ActiveDataProvider::class,
            'query' => $query,
        ]);
    }


    public function actionSearch($keyword, $type = null)
    {
        $query = Content::find()->where(['content_local.language' => language()])->andWhere(new Expression('content_local.plain_text like :keyword OR content_local.title like :keyword OR content_local.excerpt like :keyword', [':keyword' => "%$keyword%"]))->joinWith(['local'], false, 'INNER JOIN')->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_ASC]);
        if ($type) {
            $query = $query->andWhere(['content.type' => $type]);
        }

        return \createObject([
            'class' => ActiveDataProvider::class,
            'query' => $query,
        ]);
    }

    public function actionBlogs($page = 1, $pageSize = 6)
    {
        $limit = $pageSize;
        $offset = ($page - 1) * $pageSize;

        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->where([
                'content.type' => 'blogs',
                'content_local.language' => language(),
                'content.status' => ContentStatus::ACTIVE->value
            ]);

        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');
        $blogsCount = $query->count();
        $query->offset($offset)->limit($limit);

        $blogs =  $query->all();
        $isThereMore = ($blogsCount - ($pageSize * $page)) > 0  ? true : false;

        return [
            'blogs' => $blogs,
            'isThereMore' => $isThereMore,
        ];
    }
}
