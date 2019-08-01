<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/1/2019
 * Time: 11:00 AM
 */

namespace common\shortcodes;


use cnd\core\components\ShortCode;
use cnd\core\interfaces\IShortCode;
use yii\helpers\Html;

class Div extends ShortCode implements IShortCode
{
    public $id = null;
    public $class = null;
    public $style = null;
    public function run()
    {
        $options = [];
        if($this->id){
            $options['id'] = $this->id;
        }
        if($this->class){
            $options['class'] = $this->class;
        }
        if($this->style){
            $options['style'] = $this->style;
        }
        return Html::tag('div',$this->contentInside, $options);
    }

    public static function definition()
    {
        return [
            'tagName' => 'div',
            'expression' => '[div id="div-1" class="cls cls-one" style="color:red;" ][/div]',
            'description' => 'Div Container',
            'selfClosing' => false,
            'attributes' => [
                'id' => [
                    'type' => 'text',
                    'required' => false,
                    'value' => '',
                    'description' => 'div id',
                ],
                'class' => [
                    'type' => 'text',
                    'required' => false,
                    'value' => '',
                    'description' => 'div class',
                ],
                'style' => [
                    'type' => 'text',
                    'required' => false,
                    'value' => '',
                    'description' => 'div inline style',
                ],
            ],
        ];
    }
}