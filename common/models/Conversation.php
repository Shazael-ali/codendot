<?php

namespace common\models;

use cnd\core\components\ActiveRecord;
use Yii;

/**
 * This is the model class for table "{{%conversation}}".
 *
 * @property int $id
 * @property string $client
 * @property string $name
 * @property int $from_admin
 * @property string $message
 * @property string $file
 * @property string $extension
 * @property string $size
 * @property string $date_time
 * @property int $created_at
 * @property int $updated_at
 */
class Conversation extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%conversation}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['from_admin'], 'integer'],
            [['message', 'file'], 'string'],
            [['date_time'], 'safe'],
            [['client', 'name', 'extension', 'size'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'client' => 'Client',
            'name' => 'Name',
            'from_admin' => 'From Admin',
            'message' => 'Message',
            'file' => 'File',
            'extension' => 'Extension',
            'size' => 'Size',
            'date_time' => 'Date Time',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
