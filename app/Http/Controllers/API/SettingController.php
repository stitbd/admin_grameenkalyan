<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Settings;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Settings::first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Setting not found',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'company_name'         => $setting->company_name,
                'email'                 => $setting->email,
                'fav_icon'             => $this->fullUrl($setting->fav_icon),
                'logo'                 => $this->fullUrl($setting->logo),
                'footer_logo'          => $this->fullUrl($setting->footer_logo),
                'contact_number_one'   => $setting->contact_number_one,
                'contact_number_two'   => $setting->contact_number_two,
                'contact_number_three' => $setting->contact_number_three,
                'helpline'              => $setting->helpline,
                'address'              => $setting->address,
                'map_link'             => $setting->map_link,
                'facebook_link'        => $setting->facebook_link,
                'linkedin_link'        => $setting->linkedin_link,
                'youtube_link'         => $setting->youtube_link,
                'copyright_text'       => $setting->copyright_text,
                'tag_line'             => $setting->tag_line,
            ],
        ]);
    }

    /**
     * DB te "/uploads/setting/abc.webp" thake, API te full URL dibe
     * (frontend alada domain e thakleo image load hobe)
     */
    private function fullUrl($path)
    {
        return $path ? asset($path) : null;
    }
}
