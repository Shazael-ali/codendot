<?php

namespace app\models;

use app\enums\SettingType;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

/**
 * This is the model class for table "{{%setting}}".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $value
 * @property string|null $type
 * @property int $created_at
 * @property int $updated_at
 */
class Setting extends \app\components\inherits\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%setting}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['value', 'type'], 'string'],
            [['name'], 'string', 'max' => 255],
            [['name'], 'unique'],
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
            'value' => 'Value',
            'type' => 'Type',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * {@inheritdoc}
     * @return \app\queries\SettingQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\queries\SettingQuery(get_called_class());
    }

    protected static function saveSetting($name, $value, $type)
    {
        $model = static::find()->where(['name' => $name, 'type' => $type])->one();
        if (!$model) {
            $model = new static();
            $model->name = $name;
            $model->type = $type;
        }
        $model->value = $value;
        return $model->save();
    }

    public static function setSystem($name, $value)
    {
        return static::saveSetting($name, $value, SettingType::SYSTEM->value);
    }

    public static function setReference($name, $value)
    {
        return static::saveSetting($name, $value, SettingType::REFERENCE->value);
    }

    public static function setUser($name, $value)
    {
        return static::saveSetting($name, $value, SettingType::USER->value);
    }

    protected static function getSetting($name, $type)
    {
        $model = static::find()->where(['name' => $name, 'type' => $type])->one();
        if (!$model) {
            $model = new static();
            $model->name = $name;
            $model->type = $type;
            $model->save();
        }
        return $model;
    }

    public static function system($name)
    {
        return static::getSetting($name, SettingType::SYSTEM->value);
    }

    public static function reference($name)
    {
        return static::getSetting($name, SettingType::REFERENCE->value);
    }

    public static function user($name)
    {
        return static::getSetting($name, SettingType::USER->value);
    }

    public static function all(SettingType $type)
    {
        return ArrayHelper::map(static::find()->where(['type' => $type->value])->all(), 'name', function ($row) {
            return $row->getResolvedValue();
        });
    }

    public function   getResolvedValue()
    {
        return isJson($this->value) ? Json::decode($this->value) : $this->value;
    }

    public function fields()
    {
        $list = parent::fields();
        $list['value'] = function () {
            return isJson($this->value) ? Json::decode($this->value) : $this->value;
        };
        return $list;
    }
}
