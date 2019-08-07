<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 8/7/2019
 * Time: 8:07 AM
 */

use backend\controllers\RulesController;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\JqueryAsset;
use yii\web\View;

assert($this instanceof View);
assert($this->context instanceof RulesController);

$this->title = "Website Friendly Url";
$containedStyle = 'text-align:center;white-space: nowrap;width:1%;';
?>
    <div id="rules-management">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-condensed table-hover table-striped"
                           style="table-layout: auto;margin:0;">
                        <thead>
                        <tr>
                            <th style="<?= $containedStyle ?>">Pattern</th>
                            <th style="<?= $containedStyle ?>">Route</th>
                            <th style="<?= $containedStyle ?>">Params</th>
                            <th style="<?= $containedStyle ?>">Delete</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(row, index) in data" :key="index">
                            <td>
                                <input type="text" class="form-control" v-model="row.pattern" :readonly="index === 0">
                            </td>
                            <td>
                                <input type="text" class="form-control" v-model="row.route" :readonly="index === 0">
                            </td>
                            <td>
                                <table class="table table-bordered table-condensed table-hover table-striped"
                                       style="table-layout: auto;margin:0;">
                                    <tr v-for="(value, i) in row.defaults" :key="i">
                                        <td style="<?= $containedStyle ?>">
                                            <input type="text" class="form-control" v-model="row.defaults[i].name"
                                                   placeholder="Param Name">
                                        </td>
                                        <td style="<?= $containedStyle ?>">
                                            <input type="text" class="form-control" v-model="row.defaults[i].value"
                                                   placeholder="Param Value">
                                        </td>
                                        <td style="<?= $containedStyle ?>">
                                            <button class="btn btn-danger btn-xs btn-block"
                                                    @click="removeParam(index, i)">
                                                <span class="glyphicon glyphicon-remove"></span>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            <button class="btn btn-success btn-xs btn-block" @click="addParam(index)">
                                                <span class="glyphicon glyphicon-plus"></span>
                                            </button>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td>
                                <button class="btn btn-danger btn-xs btn-block" @click="removeRow(index)"
                                        v-if="index !== 0">
                                    <span class="glyphicon glyphicon-remove"></span>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <button class="btn btn-success btn-xs btn-block" @click="addRow()">
                                    <span class="glyphicon glyphicon-plus"></span>
                                </button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="panel-footer">
                <button class="btn btn-primary btn-block" @click="save">
                    <span class="glyphicon glyphicon-floppy-disk"></span>
                </button>
            </div>
        </div>
    </div>
<?php
$dataList = Json::encode($data);
$url = Url::to(['/rules/save']);
$ready = <<< JS
rulesManagement('#rules-management',{$dataList},'{$url}');
JS;

$this->registerJs($ready);

$this->registerJsFile(Yii::$app->helper->getAssetUrl('@npm/vue/dist/vue' . (YII_ENV_DEV ? '' : '.min') . '.js'), [
    'depends' => JqueryAsset::className(),
]);

$this->registerJsFile(Yii::$app->helper->getAssetUrl('@backend/assets/dist/js/rules-management.js'), [
    'depends' => JqueryAsset::className(),
]);