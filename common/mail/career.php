<table style="width: 100%;">
    <tr>
        <th style="text-align:left;color:#008ecd;max-width: 150px;">Career [#<?= $model->careerId ?>]</th>
        <td style="text-align:left;color:#222;"><?= $model->careerTitle ?></td>
    </tr>
    <tr>
        <th style="text-align:left;color:#008ecd;max-width: 150px;">Name</th>
        <td style="text-align:left;color:#222;"><?= $model->name ?></td>
    </tr>
    <tr>
        <th style="text-align:left;color:#008ecd;max-width: 150px;">Email</th>
        <td style="text-align:left;color:#222;">
            <a href="mailto:<?= $model->email ?>" target="_blank"><?= $model->email ?></a>
        </td>
    </tr>
    <tr>
        <th style="text-align:left;color:#008ecd;max-width: 150px;">Phone</th>
        <td style="text-align:left;color:#222;">
            <a href="tel:<?= $model->phone ?>" target="_blank"><?= $model->phone ?></a>
        </td>
    </tr>
    <tr>
        <th style="text-align:left;color:#008ecd;max-width: 150px;">Linkedin Profile</th>
        <td style="text-align:left;color:#222;">
            <a href="<?= $model->linkedin ?>" target="_blank"><?= $model->linkedin ?></a>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="text-align:left;color:#222; padding: 25px 0;font-size:18px;"><?= nl2br($model->body) ?></td>
    </tr>
</table>
