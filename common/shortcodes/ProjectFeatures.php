<?php
/**
 * Created by PhpStorm.
 * Project: codendot
 * Company: Codendot <https://codendot.com>
 * User: Jawdat Sobh <jawdat@codendot.com>
 * Date: 7/24/2019
 * Time: 3:35 PM
 */

namespace common\shortcodes;


use cnd\core\components\ShortCode;
use cnd\core\interfaces\IShortCode;

class ProjectFeatures extends ShortCode implements IShortCode
{

    public function run() {
        ob_start();
        ?>
        <div class="project-features"><?= $this->contentInside ?></div>
        <?php
        return ob_get_clean();
    }
    public static function definition() {
        return [
            'tagName' => 'project-features',
            'expression' => '[project-features][/project-features]',
            'description' => 'Render project features',
            'selfClosing' => false,
            'attributes' => [],
        ];
    }
}