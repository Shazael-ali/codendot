<?php
/**
 * Created by PhpStorm.
 * Project: beta.codendot
 * Company: Codendot <https://codendot.com>
 * User: User
 * Date: 4/1/2020
 * Time: 10:33 AM
 *
 * @var $model ContactForm
 */

use frontend\models\ContactForm;

?>
<table style="width: 100%;">
    <tr>
        <th style="text-align:left;color:#008ecd;max-width: 150px;">Name</th>
        <td style="text-align:left;color:#222;"><?= $model->name ?></td>
    </tr>
    <tr>
        <th style="text-align:left;color:#008ecd;max-width: 150px;">Email</th>
        <td style="text-align:left;color:#222;"><?= $model->email ?></td>
    </tr>
    <tr>
        <th style="text-align:left;color:#008ecd;max-width: 150px;">Phone</th>
        <td style="text-align:left;color:#222;"><?= $model->phone ?></td>
    </tr>
    <tr>
        <td colspan="2" style="text-align:left;color:#222; padding: 25px 0;font-size:18px;"><?= nl2br($model->body) ?></td>
    </tr>
</table>
