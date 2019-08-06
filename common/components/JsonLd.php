<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/6/2019
 * Time: 12:30 PM
 */

namespace common\components;


use Yii;
use yii\base\Component;
use yii\helpers\Json;

class JsonLd extends Component
{
    protected $_list = [];
    public $isChild = false;
    public $isBlock = false;

    protected function createInstance($name, $callback, $isChild = false, $isBlock = true, $isArray = false){
        $obj = Yii::createObject([
            'class' => static::className(),
            'isChild' => $isChild,
            'isBlock' => $isBlock,
        ]);
        if($isArray){
            $this->_list[] = &$obj;
        }else{
            $this->_list[$name] = &$obj;
        }
        $callback($obj);
        $obj = $obj->render();

    }

    public function block($callback){
        $this->createInstance(null, $callback, false, true, true);
        return $this;
    }

    public function child($name, $callback){
        $this->createInstance($name, $callback, true, false, false);
        return $this;
    }

    public function item($callback){
        $this->createInstance(null, $callback, true, false, true);
        return $this;
    }

    public function type($name)
    {
        $this->_list['@type'] = $name;
        return $this;
    }

    public function id($id)
    {
        $this->_list['@id'] = $id;
        return $this;
    }

    public function add($name, $value)
    {
        $this->_list[$name] = $value;
        return $this;
    }

    public function render()
    {
        if($this->isChild) {
            return $this->_list;
        }else if($this->isBlock){
            $this->_list['@context'] = 'http://schema.org/';
            return $this->_list;
        }
        $data = Json::encode($this->_list, JSON_PRETTY_PRINT);
        $script = <<< HTML
<script type="application/ld+json">
    {$data}
</script>
HTML;
        return $script;
    }
}