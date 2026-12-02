<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HealthPackageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class HealthPackageContentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:health-package-content.view')->only(['index']);
        $this->middleware('permission:health-package-content.create')->only(['create', 'store']);
        $this->middleware('permission:health-package-content.edit')->only(['edit', 'update',]);
        $this->middleware('permission:health-package-content.delete')->only(['destroy']);
    }
    private $uploadPath = '/uploads/health_package_content/banner_image/';

    // WebP quality (0-100). 80 = size onek kome, kintu chokhe quality kharap dekha jay na.
    private $webpQuality = 80;

    // null = height/width kokhono change hobe na (shudhu compress hobe).
    // Boro image choto korte chaile 1920 moto value dao.
    private $maxDimension = null;

    public function index(Request $request)
    {
        $rows = HealthPackageContent::query()
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('banner_title', 'like', "%{$q}%")
                        ->orWhere('heading', 'like', "%{$q}%")
                        ->orWhere('title_one', 'like', "%{$q}%")
                        ->orWhere('title_two', 'like', "%{$q}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('backend.health-package-content.index', compact('rows'));
    }

    public function create()
    {
        $row = new HealthPackageContent();
        return view('backend.health-package-content.create', compact('row'));
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $banner = '';

        try {
            DB::beginTransaction();

            $data = $validator->validated();
            unset($data['banner_image']);

            if ($request->hasFile('banner_image')) {
                $banner = $this->saveBanner($request->file('banner_image'));
                $data['banner_image'] = $banner;
            }

            HealthPackageContent::create($data);

            DB::commit();
            return redirect('/admin/health-package-content')->with('success', 'Content has been created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            // DB fail hole upload hoye jawa file ta muche felo
            $this->deleteImageFile($banner);
            return back()->withInput()->with('error', 'Something went wrong! Please try again');
        }
    }

    public function show($id)
    {
        $row = HealthPackageContent::findOrFail($id);
        return view('backend.health-package-content.show', compact('row'));
    }

    public function edit($id)
    {
        $row = HealthPackageContent::findOrFail($id);
        return view('backend.health-package-content.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $content = HealthPackageContent::findOrFail($id);

        $validator = $this->validator($request);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $oldBanner = $content->banner_image;
        $newBanner = '';

        try {
            DB::beginTransaction();

            $data = $validator->validated();
            unset($data['banner_image']);

            if ($request->hasFile('banner_image')) {
                $newBanner = $this->saveBanner($request->file('banner_image'));
                $data['banner_image'] = $newBanner;
            }

            $content->update($data);

            DB::commit();

            // Notun image save hole purano image file delete
            if ($newBanner) {
                $this->deleteImageFile($oldBanner);
            }

            return redirect('/admin/health-package-content')->with('success', 'Content has been updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            // DB fail hole notun upload hoye jawa file ta muche felo
            $this->deleteImageFile($newBanner);
            return back()->withInput()->with('error', 'Something went wrong! Please try again');
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $content = HealthPackageContent::findOrFail($id);
            $banner  = $content->banner_image;

            $content->delete();

            DB::commit();

            $this->deleteImageFile($banner);

            return back()->with('success', 'The item has been deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong! Please try again');
        }
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'banner_image'               => 'nullable|mimes:jpeg,jpg,png,webp',
            'banner_title'               => 'nullable|string|max:255',
            'banner_subtitle'            => 'nullable|string|max:255',
            'heading'                    => 'nullable|string|max:255',
            'title_one'                  => 'nullable|string|max:255',
            'title_two'                  => 'nullable|string|max:255',
            'description'                => 'nullable|string',
            'feature_one'                => 'nullable|string|max:255',
            'feature_two'                => 'nullable|string|max:255',
            'feature_three'              => 'nullable|string|max:255',
            'health_card_title'          => 'nullable|string|max:255',
            'health_card_description'    => 'nullable|string',
            'custom_package_title'       => 'nullable|string|max:255',
            'custom_package_description' => 'nullable|string',
            'custom_package_button_text' => 'nullable|string|max:255',
        ], [
            'banner_image.mimes'    => 'Banner Image should be in jpeg,jpg,png,webp format',
            'banner_image.uploaded' => 'Image upload failed. File is too large for the server upload limit (php.ini)',
        ]);
    }

    /**
     * Banner image ke WebP te compress kore save kore, database e rakhar moto path return kore.
     */
    private function saveBanner($file)
    {
        $this->raiseMemoryLimit();

        $dir = public_path($this->uploadPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $baseName = time() . '_' . uniqid();

        // compress + convert to webp
        if ($this->convertToWebp($file, $dir . $baseName . '.webp')) {
            $finalName = $baseName . '.webp';
        } else {
            // GD/webp support na thakle ba convert fail korle original file ta e save hobe
            $finalName = $baseName . '.' . $file->getClientOriginalExtension();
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
        $mime = $file->getMimeType();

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

        // palette (indexed) PNG ke truecolor e convert kora lage, na hole webp save hoy na
        if (!imageistruecolor($image)) {
            imagepalettetopruecolor($image);
        }

        // phone er photo te rotation thik rakha
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($realPath);
            $orientation = $exif['Orientation'] ?? 1;
            $angle = 0;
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

        // $maxDimension null hole resize hobe na (height/width ager moto thakbe)
        $width = imagesx($image);
        $height = imagesy($image);
        if ($this->maxDimension && ($width > $this->maxDimension || $height > $this->maxDimension)) {
            $ratio = min($this->maxDimension / $width, $this->maxDimension / $height);
            $newWidth = (int) round($width * $ratio);
            $newHeight = (int) round($height * $ratio);

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            $this->freeImage($image);
            $image = $resized;
        }

        // PNG transparency thik rakha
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

    /**
     * Boro image process korte GD e beshi memory lage, tai memory_limit 512M er niche hole barano hoy.
     */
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
