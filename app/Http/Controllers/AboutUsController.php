<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use Illuminate\Http\Request;
use Validator;
use DB;

class AboutUsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:about-us-content.view')->only(['index']);
        $this->middleware('permission:about-us-content.create')->only(['create', 'store']);
        $this->middleware('permission:about-us-content.edit')->only(['edit', 'update',]);
        $this->middleware('permission:about-us-content.delete')->only(['destroy']);
    }

    private $uploadPath = '/uploads/contents/';

    // WebP quality (0-100). 80 = boro size komano, kintu chokhe quality kharap dekha jay na.
    // Aro bhalo quality chaile 85-90 koro.
    private $webpQuality = 80;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $query = AboutUs::select();
            if ($request->q) {
                $query = $query->where('title', 'LIKE', "%{$request->q}%");
            }
            $rows = $query->latest('id')->paginate(30);

            return view('backend.about-us-contents.index', compact('rows'));
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.about-us-contents.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'banner_image' => 'required|mimes:jpeg,jpg,png',
                'mission' => 'required',
                'vision' => 'required',
                'company_intro_title' => 'required',
                'company_intro_description' => 'required',
                'inception_banner_image' => 'required|mimes:jpeg,jpg,png',
                'inception_title' => 'required',
                'inception_details' => 'required',
                'presence_title' => 'required',
                'presence_sub_title' => 'required',
                'presence_banner_image' => 'required|mimes:jpeg,jpg,png',
                'presence_details' => 'required',
            ],
            [
                'title.required' => "Title field is Required",
                'banner_image.required' => "Banner Image field is Required",
                'banner_image.mimes' => "Banner Image should be in jpeg,jpg,png format",
                'mission.required' => "Mission field is Required",
                'vision.required' => "Vision field is Required",
                'company_intro_title.required' => "Company Intro Title field is Required",
                'company_intro_description.required' => "Company Intro Description field is required",
                'inception_banner_image.required' => "Inception Banner Image field is Required",
                'inception_banner_image.mimes' => "Inception Banner Image should be in jpeg,jpg,png format",
                'inception_title.required' => "Inception title field is required",
                'inception_details.required' => "Inception details field is required",
                'presence_title.required' => "Presence title field is required",
                'presence_sub_title.required' => "Presence sub-title field is required",
                'presence_banner_image.required' => "Presence Banner Image field is Required",
                'presence_banner_image.mimes' => "Presence Banner Image should be in jpeg,jpg,png format",
                'presence_details.required' => "Presence details field is required",
            ]
        );

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $banner_image = '';
            $inception_banner_image = '';
            $presence_banner_image = '';

            if ($request->hasfile('banner_image')) {
                $banner_image = $this->saveImage($request->file('banner_image'));
            };

            if ($request->hasfile('inception_banner_image')) {
                $inception_banner_image = $this->saveImage($request->file('inception_banner_image'));
            };

            if ($request->hasfile('presence_banner_image')) {
                $presence_banner_image = $this->saveImage($request->file('presence_banner_image'));
            };

            AboutUs::create([
                'title' => $request->title ?? '',
                'banner_image' => $banner_image ?? '',
                'mission' => $request->mission ?? '',
                'vision' => $request->vision ?? '',
                'company_intro_title' => $request->company_intro_title ?? '',
                'company_intro_description' => $request->company_intro_description ?? '',
                'inception_banner_image' => $inception_banner_image ?? '',
                'inception_title' => $request->inception_title ?? '',
                'inception_details' => $request->inception_details ?? '',
                'presence_title' => $request->presence_title ?? '',
                'presence_sub_title' => $request->presence_sub_title ?? '',
                'presence_banner_image' => $presence_banner_image ?? '',
                'presence_details' => $request->presence_details ?? '',
                'impact_areas_title_one' => $request->impact_areas_title_one,
                'impact_areas_title_two' => $request->impact_areas_title_two,
                'impact_areas_title_three' => $request->impact_areas_title_three,
                'story_of_inception_title' => $request->story_of_inception_title,
                'our_production_title' => $request->our_production_title,
                'our_production_subtitle' => $request->our_production_subtitle,
                'board_members_title' => $request->board_members_title,
            ]);
            DB::commit();
            return redirect("/admin/about-us")->with('success', 'New data has been added successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $row = AboutUs::find($id);
        return view('backend.about-us-contents.edit', compact('row'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'banner_image' => 'mimes:jpeg,jpg,png',
                'mission' => 'required',
                'vision' => 'required',
                'company_intro_title' => 'required',
                'company_intro_description' => 'required',
                'inception_banner_image' => 'mimes:jpeg,jpg,png',
                'inception_title' => 'required',
                'inception_details' => 'required',
                'presence_title' => 'required',
                'presence_sub_title' => 'required',
                'presence_banner_image' => 'mimes:jpeg,jpg,png',
                'presence_details' => 'required',
            ],
            [
                'title.required' => "Title field is Required",
                'banner_image.mimes' => "Banner Image should be in jpeg,jpg,png format",
                'mission.required' => "Mission field is Required",
                'vision.required' => "Vision field is Required",
                'company_intro_title.required' => "Company Intro Title field is Required",
                'company_intro_description.required' => "Company Intro Description field is required",
                'inception_banner_image.mimes' => "Inception Banner Image should be in jpeg,jpg,png format",
                'inception_title.required' => "Inception title field is required",
                'inception_details.required' => "Inception details field is required",
                'presence_title.required' => "Presence title field is required",
                'presence_sub_title.required' => "Presence sub-title field is required",
                'presence_banner_image.mimes' => "Presence Banner Image should be in jpeg,jpg,png format",
                'presence_details.required' => "Presence details field is required",
            ]
        );

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();
            $params = [
                'title' => $request->title ?? '',
                'mission_vision_title' => $request->mission_vision_title ?? '',
                'mission_vision_subtitle' => $request->mission_vision_subtitle ?? '',
                'mission' => $request->mission ?? '',
                'vision' => $request->vision ?? '',
                'company_intro_title' => $request->company_intro_title ?? '',
                'company_intro_description' => $request->company_intro_description ?? '',
                'inception_title' => $request->inception_title ?? '',
                'inception_details' => $request->inception_details ?? '',
                'presence_title' => $request->presence_title ?? '',
                'presence_sub_title' => $request->presence_sub_title ?? '',
                'presence_details' => $request->presence_details ?? '',
                'impact_areas_title_one' => $request->impact_areas_title_one,
                'impact_areas_title_two' => $request->impact_areas_title_two,
                'impact_areas_title_three' => $request->impact_areas_title_three,
                'story_of_inception_title' => $request->story_of_inception_title,
                'our_production_title' => $request->our_production_title,
                'our_production_subtitle' => $request->our_production_subtitle,
                'board_members_title' => $request->board_members_title,
            ];

            if ($request->hasfile('banner_image')) {
                $banner_image = $this->saveImage($request->file('banner_image'));
                $params['banner_image'] = $banner_image ?? '';
            };

            if ($request->hasfile('inception_banner_image')) {
                $inception_banner_image = $this->saveImage($request->file('inception_banner_image'));
                $params['inception_banner_image'] = $inception_banner_image ?? '';
            };

            if ($request->hasfile('presence_banner_image')) {
                $md_thumb_image = $this->saveImage($request->file('presence_banner_image'));
                $params['presence_banner_image'] = $md_thumb_image ?? '';
            };

            AboutUs::where('id', $id)->update($params);

            DB::commit();
            return redirect("/admin/about-us")->with('success', 'Data has been updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $dataObj = AboutUs::find($id);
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
     * Original width/height change kora hoy na.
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
