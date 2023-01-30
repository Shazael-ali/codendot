<?php

namespace app\modules\api\admin\controllers;

use app\components\inherits\rest\SController;

class MediaController extends SController
{
    public function actionUploadImage()
    {
        $section = post('section', 'images');
        $base64 = post('base64');
        $path = \ensureDirExist('@public/uploads/' . $section . '/' . date('Y/m/d'));
        $extension = explode('/', mime_content_type($base64))[1];
        $filename = rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . time() . '.' . $extension;
        if (file_put_contents($path . '/' . $filename, file_get_contents($base64))) {
            $size = getimagesize($path . '/' . $filename);
            return [
                'url' => \baseUrl() . '/uploads/' . $section . '/' . date('Y/m/d') . '/' . $filename,
                'size' => sizeFormat(\filesize($path . '/' . $filename)),
                'width' => $size[0],
                'height' => $size[1],
                'mime' => $size['mime'],
                'bits' => $size['bits'],
            ];
        }
        error("Image not uploaded, try again");
    }
}
