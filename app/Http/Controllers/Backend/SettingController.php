<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:setting.edit')->only(['edit', 'update']);
    }
    private $uploadPath = '/uploads/setting/';

    // WebP quality (0-100)
    private $webpQuality = 80;

    // null = height/width kokhono change hobe na (shudhu compress hobe).
    private $maxDimension = null;

    // je image field gula upload hoy
    private $imageFields = ['fav_icon', 'logo', 'footer_logo'];

    /**
     * Setting row ta (ekta-i row, age thekei insert kora thake)
     */
    public function edit()
    {
        $row = Settings::firstOrFail();

        return view('backend.setting.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $setting = Settings::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'company_name'       => 'nullable|string|max:255',
            'fav_icon'           => 'nullable|mimes:jpeg,jpg,png,ico,svg|max:2048',
            'logo'               => 'nullable|mimes:jpeg,jpg,png',
            'footer_logo'        => 'nullable|mimes:jpeg,jpg,png',

            'contact_number_one'   => 'nullable|string|max:255',
            'contact_number_two'   => 'nullable|string|max:255',
            'contact_number_three' => 'nullable|string|max:255',
            'address'            => 'nullable|string',
            'facebook_link'      => 'nullable|string',
            'linkedin_link'      => 'nullable|string',
            'youtube_link'       => 'nullable|string',
            'copyright_text'     => 'nullable|string',
            'tag_line'           => 'nullable|string',
        ], [
            'fav_icon.mimes'          => 'Fav Icon should be in jpeg,jpg,png,ico,svg format',
            'logo.mimes'              => 'Logo should be in jpeg,jpg,png format',
            'footer_logo.mimes'       => 'Footer Logo should be in jpeg,jpg,png format',
            'fav_icon.uploaded'       => 'Fav Icon upload failed. File is too large for the server upload limit (php.ini)',
            'logo.uploaded'           => 'Logo upload failed. File is too large for the server upload limit (php.ini)',
            'footer_logo.uploaded'    => 'Footer Logo upload failed. File is too large for the server upload limit (php.ini)',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $newFiles = [];   // notun upload hoye jawa file (fail hole delete korte hobe)
        $oldFiles = [];   // purano file (success hole delete korte hobe)

        try {
            DB::beginTransaction();

            $params = $request->only([
                'company_name',
                'email',
                'contact_number_one',
                'contact_number_two',
                'contact_number_three',
                'helpline',
                'address',
                'map_link',
                'facebook_link',
                'linkedin_link',
                'youtube_link',
                'instagram_link',
                'copyright_text',
                'tag_line',
            ]);

            foreach ($this->imageFields as $field) {
                if ($request->hasFile($field)) {
                    $newPath = $this->saveImage($request->file($field), $field);

                    $newFiles[]       = $newPath;
                    $oldFiles[]       = $setting->{$field};
                    $params[$field]   = $newPath;
                }
            }

            $setting->update($params);

            DB::commit();

            // Success hole purano image file gula delete
            foreach ($oldFiles as $old) {
                $this->deleteImageFile($old);
            }

            return back()->with('success', 'Setting has been updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            // DB fail hole notun upload hoye jawa file gula muche felo
            foreach ($newFiles as $new) {
                $this->deleteImageFile($new);
            }

            return back()->withInput()->with('error', 'Something went wrong! Please try again');
        }
    }

    private function saveImage($file, $field)
    {
        $this->raiseMemoryLimit();

        $dir = public_path($this->uploadPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $baseName = $field . '_' . time() . '_' . uniqid();
        $ext      = strtolower($file->getClientOriginalExtension());

        // ico / svg compress kora jay na, direct save
        if (in_array($ext, ['ico', 'svg'])) {
            $finalName = $baseName . '.' . $ext;
            $file->move($dir, $finalName);
            return $this->uploadPath . $finalName;
        }

        // compress + convert to webp (fav_icon bade)
        if ($field !== 'fav_icon' && $this->convertToWebp($file, $dir . $baseName . '.webp')) {
            $finalName = $baseName . '.webp';
        } else {
            // fav_icon ba convert fail hole original file ta e save hobe
            $finalName = $baseName . '.' . $ext;
            $file->move($dir, $finalName);
        }

        return $this->uploadPath . $finalName;
    }

    /**
     * Image ke compress kore WebP e convert kore $destination e save kore.
     * Success hole true, fail hole false return kore.
     */
    private function convertToWebp($file, $destination)
    {
        if (!function_exists('imagewebp')) {
            return false;
        }

        $realPath = $file->getRealPath();
        $mime     = $file->getMimeType();

        switch ($mime) {
            case 'image/jpeg':
                $image = @imagecreatefromjpeg($realPath);
                break;
            case 'image/png':
                $image = @imagecreatefrompng($realPath);
                break;
            case 'image/webp':
                $image = @imagecreatefromwebp($realPath);
                break;
            default:
                return false;
        }

        if (!$image) {
            return false;
        }

        // palette (indexed) PNG ke truecolor e convert kora lage
        if (!imageistruecolor($image)) {
            imagepalettetopruecolor($image);
        }

        // phone er photo te rotation thik rakha
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif        = @exif_read_data($realPath);
            $orientation = $exif['Orientation'] ?? 1;
            $angle       = 0;
            if ($orientation == 3) {
                $angle = 180;
            } elseif ($orientation == 6) {
                $angle = -90;
            } elseif ($orientation == 8) {
                $angle = 90;
            }
            if ($angle !== 0) {
                $rotated = imagerotate($image, $angle, 0);
                if ($rotated) {
                    $this->freeImage($image);
                    $image = $rotated;
                }
            }
        }

        // $maxDimension null hole resize hobe na
        $width  = imagesx($image);
        $height = imagesy($image);
        if ($this->maxDimension && ($width > $this->maxDimension || $height > $this->maxDimension)) {
            $ratio     = min($this->maxDimension / $width, $this->maxDimension / $height);
            $newWidth  = (int) round($width * $ratio);
            $newHeight = (int) round($height * $ratio);

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            $this->freeImage($image);
            $image = $resized;
        }

        // PNG transparency thik rakha (logo er jonno khub dorkari)
        imagealphablending($image, false);
        imagesavealpha($image, true);

        $saved = imagewebp($image, $destination, $this->webpQuality);
        $this->freeImage($image);

        if (!$saved) {
            if (file_exists($destination)) {
                @unlink($destination);
            }
            return false;
        }

        return true;
    }

    private function raiseMemoryLimit()
    {
        $limit = ini_get('memory_limit');
        if ($limit === '-1') {
            return;
        }

        $value = (int) $limit;
        switch (strtoupper(substr($limit, -1))) {
            case 'G':
                $value *= 1024;
                // no break
            case 'M':
                $value *= 1024;
                // no break
            case 'K':
                $value *= 1024;
        }

        if ($value < 512 * 1024 * 1024) {
            @ini_set('memory_limit', '512M');
        }
    }

    private function freeImage($image)
    {
        // PHP 7 e GD image resource hoy, PHP 8+ e object (auto free hoy)
        if (is_resource($image)) {
            imagedestroy($image);
        }
    }

    private function deleteImageFile($imagePath)
    {
        if (!$imagePath) {
            return;
        }

        $file = public_path($imagePath);
        if (file_exists($file)) {
            @unlink($file);
        }
    }
}
