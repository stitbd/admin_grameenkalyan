<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\AboutUs;

class AboutUsContentsApiController extends BaseController
{
    public function getAboutUsContents()
    {
        $row = AboutUs::first();

        if (!$row) {
            return response()->json(null, 200);
        }

        $data = $row->toArray();
        $data['banner_image'] = $this->imageUrl($row->banner_image);

        return response()->json($data, 200);
    }

    // BaseController-e imageUrl() na thakle ei method ta rakhen
    protected function imageUrl($path)
    {
        if (!$path) {
            return null;
        }

        // already full URL hole ei ta-i return
        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        return url(ltrim($path, '/'));
    }
}
