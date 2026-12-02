<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\HealthCareContent;
use Illuminate\Http\Request;

class HealthCareContentApiController extends Controller
{
    public function getContents()
    {
        $row = HealthCareContent::first();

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
