<?php
/* @var $this yii\web\View */

$this->title = 'Manage Seo';

use yii\helpers\Html;
use yii\helpers\Url;
use cnd\grid\Attribute;
use cnd\grid\DataView;
use common\models\Seo;

$uniqueId = $this->context->uniqueId;

$dv = new DataView([
    'dataLocator' => $dataLocator,
    'searchColumns' => DataView::SEARCH_COLUMNS_TWO,
    'attributes' => [
        'id' => [
            'label' => 'ID',
            'value' => function ($attribute, $data, $view) use ($dataLocator) {
                return str_pad($data->id, 8, '0', STR_PAD_LEFT);
            },
            'filterBy' => Attribute::FILTER_NUMBER,
        ],
        'code' => [
            'label' => 'Code',
            'value' => function ($attribute, $data, $view) use ($dataLocator) {
                return $data->code;
            },
        ],
        'name' => [
            'label' => 'Name',
            'value' => function ($attribute, $data, $view) use ($dataLocator) {
                return $data->name;
            },
        ],
        'title' => [
            'label' => 'Title',
            'value' => function ($attribute, $data, $view) use ($dataLocator) {
                return $data->title;
            },
        ],
        'description' => [
            'label' => 'Description',
            'value' => function ($attribute, $data, $view) use ($dataLocator) {
                return $data->description;
            },
        ],
        'keywords' => [
            'label' => 'Keywords',
            'value' => function ($attribute, $data, $view) use ($dataLocator) {
                return $data->keywords;
            },
        ],
    ],
    'headerLinks' => [
        Yii::$app->permission->can('/' . $uniqueId . '/manage') ? Html::a('Add New', Url::to(['manage']), ['class' => 'btn btn-success']) : null,
    ],
    'rowLinks' => [
        function ($row) use ($uniqueId) {
            if (Yii::$app->permission->can('/' . $uniqueId . '/manage')) {
                return Html::a('Edit', Url::to(['manage', 'id' => $row->id]), ['class' => 'btn btn-info']);
            }
            return null;
        },
        function ($row) use ($uniqueId) {
            if (Yii::$app->permission->can('/' . $uniqueId . '/delete')) {
                return Html::a('Delete', Url::to(['delete', 'id' => $row->id]), ['class' => 'btn btn-danger', 'data-confirm' => 'Are You Sure?']);
            }
            return null;
        },
    ]
]);
$dv->addView('grid', [
    'class' => '\cnd\grid\GridTable',
    'columns' => [
        'id' => [
            'sortable' => true,
        ],
        'code' => [
            'sortable' => true,
        ],
        'name' => [
            'sortable' => true,
        ],
        'title' => [
            'sortable' => true,
        ],
        'description' => [
            'sortable' => true,
        ],
        'keywords' => [
            'sortable' => true,
        ],
    ]
]);
echo $dv->render();
