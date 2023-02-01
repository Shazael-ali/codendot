<?php

namespace app\modules\api\admin\controllers;

use app\components\inherits\rest\Controller;

class PublicController extends Controller
{
    public function actionFetchUrl($url)
    {
        $meta = get_meta_tags($url);
        return [
            'success' => 1,
            'link' => $url,
            'meta' => [
                ...$meta,
                'title' => $meta['title'] ?? $meta['twitter:title'] ?? $meta['og:title'] ?? $meta['apple-mobile-web-app-title'] ?? '',
                'description' => $meta['description'] ?? $meta['twitter:description'] ?? $meta['og:description'] ?? '',
                'site_name' => $meta['author'] ?? $meta['twitter:domain'] ?? $meta['og:domain'] ?? '',
                'image' => [
                    'url' => $meta['twitter:image'] ?? $meta['og:image'] ?? '',
                ],
            ],
        ];
    }

    public function actionUploadImage()
    {
        $binary = $_FILES['image'];

        $path = \ensureDirExist('@public/uploads/editor/' . date('Y/m/d'));
        $targetFile = $path . basename($binary["name"]);
        $extension = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $filename = rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . time() . '.' . $extension;

        $size = getimagesize($binary["tmp_name"]);
        if ($size !== false) {
            if (move_uploaded_file($binary["tmp_name"], $path . '/' . $filename)) {
                return [
                    'success' => 1,
                    'file' => [
                        'url' => \baseUrl() . '/uploads/editor/' . date('Y/m/d') . '/' . $filename,
                        'size' => sizeFormat(\filesize($path . '/' . $filename)),
                        'width' => $size[0],
                        'height' => $size[1],
                        'mime' => $size['mime'],
                        'bits' => $size['bits'],
                    ],
                ];
            }
        }

        return [
            'success' => 0,
        ];
    }
}
