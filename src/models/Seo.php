<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%seo}}".
 *
 * @property int $id
 * @property string|null $target
 * @property string|null $slug
 * @property string|null $title
 * @property string|null $keywords
 * @property string|null $description
 * @property int $created_at
 * @property int $updated_at
 */
class Seo extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%seo}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['target', 'description', 'title', 'keywords', 'slug'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['target'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'target' => 'Target',
            'slug' => 'Slug',
            'title' => 'Title',
            'description' => 'Description',
            'keywords' => 'Keywords',
            'type' => 'Type',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',

        ];
    }

    /**
     * {@inheritdoc}
     * @return \app\queries\SeoQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\SeoQuery(get_called_class());
    }
}
