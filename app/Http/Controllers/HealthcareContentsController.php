<?php

namespace App\Http\Controllers;

use App\Models\HealthCareContent;
use Illuminate\Http\Request;
use Validator;
use DB;

class HealthcareContentsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:healthcare-contents.view')->only(['index']);
        $this->middleware('permission:healthcare-contents.create')->only(['create', 'store']);
        $this->middleware('permission:healthcare-contents.edit')->only(['edit', 'update']);
        $this->middleware('permission:healthcare-contents.delete')->only(['destroy']);
    }

    private $uploadPath = '/uploads/contents/';

    // WebP quality (0-100). 80 = boro size komano, kintu chokhe quality kharap dekha jay na.
    private $webpQuality = 80;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = HealthCareContent::select();
            if ($request->q) {
                $query = $query->where('banner_title', 'LIKE', "%{$request->q}%");
            }
            $rows = $query->latest('id')->paginate(30);

            return view('backend.healthcare-contents.index', compact('rows'));
        } catch (\Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.healthcare-contents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'banner_image' => 'required|mimes:jpeg,jpg,png',
                'banner_title' => 'nullable|string|max:255',
                'banner_subtitle' => 'nullable|string|max:255',
                'service_heading' => 'nullable|string|max:255',
                'service_title_one' => 'nullable|string|max:255',
                'service_title_two' => 'nullable|string|max:255',
                'medical_care_heading' => 'nullable|string|max:255',
                'medical_care_title_one' => 'nullable|string|max:255',
                'medical_care_title_two' => 'nullable|string|max:255',
                'medical_care_description' => 'nullable|string',
            ],
            [
                'banner_image.required' => "Banner Image field is Required",
                'banner_image.mimes' => "Banner Image should be in jpeg,jpg,png format",
            ]
        );

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $banner_image = null;

            if ($request->hasfile('banner_image')) {
                $banner_image = $this->saveImage($request->file('banner_image'));
            }

            HealthCareContent::create([
                'banner_image' => $banner_image,
                'banner_title' => $request->banner_title,
                'banner_subtitle' => $request->banner_subtitle,
                'service_heading' => $request->service_heading,
                'service_title_one' => $request->service_title_one,
                'service_title_two' => $request->service_title_two,
                'medical_care_heading' => $request->medical_care_heading,
                'medical_care_title_one' => $request->medical_care_title_one,
                'medical_care_title_two' => $request->medical_care_title_two,
                'medical_care_description' => $request->medical_care_description,
            ]);
            DB::commit();
            return redirect("/admin/healthcare-contents")->with('success', 'New data has been added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $row = HealthCareContent::findOrFail($id);
        return view('backend.healthcare-contents.edit', compact('row'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'banner_image' => 'mimes:jpeg,jpg,png',
                'banner_title' => 'nullable|string|max:255',
                'banner_subtitle' => 'nullable|string|max:255',
                'service_heading' => 'nullable|string|max:255',
                'service_title_one' => 'nullable|string|max:255',
                'service_title_two' => 'nullable|string|max:255',
                'medical_care_heading' => 'nullable|string|max:255',
                'medical_care_title_one' => 'nullable|string|max:255',
                'medical_care_title_two' => 'nullable|string|max:255',
                'medical_care_description' => 'nullable|string',
            ],
            [
                'banner_image.mimes' => "Banner Image should be in jpeg,jpg,png format",
            ]
        );

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $params = [
                'banner_title' => $request->banner_title,
                'banner_subtitle' => $request->banner_subtitle,
                'service_heading' => $request->service_heading,
                'service_title_one' => $request->service_title_one,
                'service_title_two' => $request->service_title_two,
                'medical_care_heading' => $request->medical_care_heading,
                'medical_care_title_one' => $request->medical_care_title_one,
                'medical_care_title_two' => $request->medical_care_title_two,
                'medical_care_description' => $request->medical_care_description,
            ];

            if ($request->hasfile('banner_image')) {
                $params['banner_image'] = $this->saveImage($request->file('banner_image'));
            }

            HealthCareContent::where('id', $id)->update($params);

            DB::commit();
            return redirect("/admin/healthcare-contents")->with('success', 'Data has been updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dataObj = HealthCareContent::findOrFail($id);
        $dataObj->delete();
        return back()->with('success', 'The item data has been deleted successfully!');
    }

    /**
     * Ekta image file compress kore WebP e save kore (height/width same thake, resize hoy na).
     * Save kora file er full path (/uploads/contents/xxx.webp) return kore.
     */
    private function saveImage($file)
    {
        $this->raiseMemoryLimit();

        $dir = public_path($this->uploadPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $baseName = time() . '_' . uniqid();

        if ($this->convertToWebp($file, $dir . $baseName . '.webp')) {
            return $this->uploadPath . $baseName . '.webp';
        }

        // GD/webp support na thakle ba convert fail korle original file ta e save hobe
        $finalName = $baseName . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $finalName);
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
            imagepalettetotruecolor($image);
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
}
