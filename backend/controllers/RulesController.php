<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/7/2019
 * Time: 8:06 AM
 */

namespace backend\controllers;

use Yii;
use cnd\core\components\SController;

class RulesController extends SController
{
    public $file = '@frontend/config/rules.php';

    public function actionIndex()
    {
        $data = include Yii::getAlias($this->file);
        return $this->render('index', ['data' => $data]);
    }

    public function actionSave()
    {
        Yii::$app->response->format = 'json';
        $data = Yii::$app->request->post('data');
        $out = [];
        if (!empty($data) && is_array($data)) {
            foreach ($data as $row) {
                $pattern = $row['pattern'];
                $route = $row['route'];
                $defaults = isset($row['defaults']) ? $row['defaults'] : [];
                $params = [];
                if(!empty($defaults) && is_array($defaults)){
                    foreach($defaults as $item){
                        $name = $item['name'];
                        $value = $item['value'];
                        $params[] = <<< PHP
            "{$name}" => "{$value}",
PHP;
                    }
                }
                $params = implode(PHP_EOL, $params);
                $out[] = <<< PHP
    [
        'pattern' => '{$pattern}',
        'route' => '{$route}',
        'defaults' => [
            {$params}
        ],
    ],
PHP;

            }
        }
        $out = implode(PHP_EOL, $out);
        $userName = Yii::$app->user->identity->name;
        $userEmail = Yii::$app->user->identity->email;
        $date = date('d/m/Y');
        $time = date('H:i A');
        $output = <<< PHP
<?php
/**
 * Created by Codendot.
 * Project: Codendot
 * Company: Codendot <https://codendot.com>
 * User: {$userName} <{$userEmail}>
 * Date: {$date}
 * Time: {$time}
 */
return [
    {$out}
];
PHP;
        $res = @file_put_contents(Yii::getAlias($this->file), $output);
        return ['saved' => $res];
    }
}