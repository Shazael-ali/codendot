<?php

namespace app\components;

use app\models\Setting;
use yii\base\Component;
use app\enums\SettingType;

class System extends Component
{
    public function syncSettings(?callable $callback = null)
    {
        $path = alias('@config/system/setting');
        $files = array_diff(\scandir($path), ['..', '.']);
        foreach ($files as $file) {
            $basename = \pathinfo($file, \PATHINFO_FILENAME);
            $filename = "$path/$file";
            $data = require $filename;
            $settings = $data['fields'];
            foreach ($settings as $filed) {
                $setting = new Setting();
                $setting->name = $basename . '.' . $filed['name'];
                $setting->type = SettingType::SYSTEM->value;
                $setting->value = '';
                if ($setting->save()) {
                    $callback && $callback("\n" . "Create Setting:" . $setting->name . "\n");
                }
            }
        }
    }
}
