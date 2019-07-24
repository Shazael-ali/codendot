<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/24/2019
 * Time: 3:39 PM
 */

namespace common\shortcodes;


use cnd\core\components\ShortCode;
use cnd\core\interfaces\IShortCode;

class ProjectFeature extends ShortCode implements IShortCode
{
    public $icon;
    public $name;
    public $grid = 1;

    public function run()
    {
        ob_start();
        ?>
        <div class="project-feature project-feature-<?= $this->grid ?>">
            <span class="icon" style="background-image:url(<?= $this->icon ?>)"></span>
            <h3 class="name"><?= $this->name ?></h3>
        </div>
        <?php
        return ob_get_clean();
    }

    public static function definition()
    {
        return [
            'tagName' => 'project-feature',
            'expression' => '[project-feature icon="[url]" name="Notifications" grid="1" /]',
            'description' => 'Project Feature Item',
            'selfClosing' => true,
            'attributes' => [
                'icon' => [
                    'type' => 'text',
                    'required' => true,
                    'value' => '',
                    'description' => 'Icon image url',
                ],
                'name' => [
                    'type' => 'text',
                    'required' => true,
                    'value' => '',
                    'description' => 'Feature Name',
                ],
                'grid' => [
                    'type' => 'number',
                    'required' => false,
                    'value' => '1',
                    'description' => 'Colspan',
                ],
            ],
        ];
    }
}