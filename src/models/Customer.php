<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%customer}}".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $mobile
 * @property string|null $attrs
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User $user
 */
class Customer extends \app\components\inherits\db\ActiveRecord
{


    public static $events = [];

    public function init()
    {
        parent::init();
        foreach (static::$events as $name => $handler) {
            $this->on($name, $handler);
        }
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%customer}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['attrs'], 'string'],
            [['name', 'mobile'], 'string', 'max' => 255],
            [['id'], 'unique'],
            [['id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'mobile' => 'Mobile',
            'attrs' => 'Attrs',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \app\queries\CustomerQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\CustomerQuery(get_called_class());
    }
}
