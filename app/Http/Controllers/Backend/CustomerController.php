<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:customer.view')->only(['index', 'getdata']);
        $this->middleware('permission:customer.create')->only(['create', 'store']);
        $this->middleware('permission:customer.edit')->only(['edit', 'update', 'toggleStatus']);
        $this->middleware('permission:customer.delete')->only(['destroy']);
    }

    private $uploadPath = '/uploads/customer/';

    // WebP quality (0-100)
    private $webpQuality = 80;

    // Boro image hole longest side ke ei size e namano hobe
    private $maxDimension = 1920;

    public function index()
    {
        return view('backend.customer.index');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {

            $imageFolder  = 'uploads/customer/';
            $defaultImage = asset('default-user.png');

            // button dekhabo kina, ei permission gulo ekbar-i check kore nilam
            $canEdit   = auth()->user()->can('customer.edit');
            $canDelete = auth()->user()->can('customer.delete');

            $query = Customer::query()
                ->with('activeCard')
                ->withCount('orders')
                ->select('customers.*');

            if (!$request->filled('order')) {
                $query->orderBy('customers.id', 'desc');
            }

            return DataTables::of($query)
                ->addColumn('image_show', function ($row) use ($imageFolder, $defaultImage) {
                    $src = $defaultImage;

                    if (!empty($row->image)) {
                        $path = ltrim($row->image, '/');

                        // DB te full path thakle seta-i, na hole folder jure
                        $relative = str_contains($path, '/') ? $path : $imageFolder . $path;

                        if (file_exists(public_path($relative))) {
                            $src = asset($relative);
                        }
                    }

                    return '<img src="' . $src . '" alt="' . e($row->name) . '"
                            onerror="this.onerror=null;this.src=\'' . $defaultImage . '\';"
                            style="width:45px;height:45px;object-fit:cover;border-radius:50%;border:1px solid #ddd;">';
                })
                ->addColumn('email_show', fn($row) => $row->email ?: '--')

                // Customer status (1 = Active, 0 = Inactive)
                ->addColumn('status_show', function ($row) {
                    if ($row->status == 1) {
                        return '<span class="badge badge-success" style="font-size:13px;">Active</span>';
                    }

                    return '<span class="badge badge-warning" style="font-size:13px;">Inactive</span>';
                })

                // Card No
                ->addColumn('card_no_show', function ($row) {
                    if (!$row->activeCard) {
                        return '--';
                    }

                    return '<span class="badge badge-primary" style="font-size:14px; letter-spacing:1px;">'
                        . e($row->activeCard->card_no) . '</span>';
                })

                // Issue date
                ->addColumn('issued_show', function ($row) {
                    if (!$row->activeCard || !$row->activeCard->issued_at) {
                        return '--';
                    }

                    return $row->activeCard->issued_at->format('d M Y');
                })

                // Expiry date
                ->addColumn('expires_show', function ($row) {
                    if (!$row->activeCard || !$row->activeCard->expires_at) {
                        return '--';
                    }

                    return $row->activeCard->expires_at->format('d M Y');
                })

                // Card status badge
                ->addColumn('card_status', function ($row) {
                    $card = $row->activeCard;

                    if (!$card) {
                        return '<span class="badge badge-secondary" style="font-size:13px;">No Card</span>';
                    }

                    if ($card->expires_at && $card->expires_at->isPast()) {
                        return '<span class="badge badge-danger" style="font-size:13px;">Expired</span>';
                    }

                    return '<span class="badge badge-success" style="font-size:13px;">Active</span>';
                })

                // card number diye search
                ->filterColumn('card_no_show', function ($query, $keyword) {
                    $query->whereHas('cards', function ($q) use ($keyword) {
                        $q->where('card_no', 'like', "%{$keyword}%");
                    });
                })

                ->addColumn('action', function ($row) use ($canEdit, $canDelete) {
                    $html = '';

                    if ($canEdit) {
                        // Edit button
                        $html .= '<button type="button" class="btn btn-sm btn-primary btn-edit-customer"
                data-id="' . $row->id . '" title="Edit">
                <i class="fa fa-edit"></i>
            </button> ';

                        // Status change button
                        if ($row->status == 1) {
                            // Active customer: click korle Inactive hobe (down arrow)
                            $html .= '<button type="button" class="btn btn-sm btn-warning btn-toggle-status"
                    data-id="' . $row->id . '" data-status="1" title="Make Inactive">
                    <i class="fa fa-arrow-down"></i>
                </button> ';
                        } else {
                            // Inactive customer: click korle Active hobe (up arrow)
                            $html .= '<button type="button" class="btn btn-sm btn-success btn-toggle-status"
                    data-id="' . $row->id . '" data-status="0" title="Make Active">
                    <i class="fa fa-arrow-up"></i>
                </button> ';
                        }
                    }

                    if ($canDelete) {
                        // Delete button
                        if ($row->orders_count > 0) {
                            $html .= '<button type="button" class="btn btn-sm btn-danger" disabled
                    title="Has existing orders, cannot delete">
                    <i class="fa fa-trash"></i>
                </button>';
                        } else {
                            $html .= '<button type="button" class="btn btn-sm btn-danger btn-delete-customer"
                    data-id="' . $row->id . '" title="Delete">
                    <i class="fa fa-trash"></i>
                </button>';
                        }
                    }

                    return $html !== '' ? $html : '--';
                })
                ->rawColumns(['image_show', 'status_show', 'card_no_show', 'card_status', 'action'])
                ->make(true);
        }
    }

    // Create
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|max:255',
            'phone'    => 'required|max:20',
            'email'    => 'nullable|email|max:255|unique:customers,email',
            'password' => 'required|min:6',
            'image'    => 'nullable|mimes:jpeg,jpg,png|max:5120',
        ], $this->messages());

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()], 422);
        }

        try {
            DB::beginTransaction();

            Customer::create([
                'name'     => $request->name,
                'phone'    => $request->phone,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'image'    => $this->saveImage($request),
                'status'    => 1,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'New customer has been created successfully!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'errors' => ['Something went wrong! Please try again'],
            ], 500);
        }
    }

    // Edit modal e data dekhanor jonno
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        $imageUrl = asset('default-user.png');
        if (!empty($customer->image)) {
            $path = ltrim($customer->image, '/');
            if (!str_contains($path, '/')) {
                $path = 'uploads/customer/' . $path;
            }
            if (file_exists(public_path($path))) {
                $imageUrl = asset($path);
            }
        }

        return response()->json([
            'id'        => $customer->id,
            'name'      => $customer->name,
            'phone'     => $customer->phone,
            'email'     => $customer->email,
            'image_url' => $imageUrl,
        ]);
    }

    // Update
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'     => 'required|max:255',
            'phone'    => 'required|max:20',
            'email'    => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'password' => 'nullable|min:6',
            'image'    => 'nullable|mimes:jpeg,jpg,png|max:5120',
        ], $this->messages());

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->all()], 422);
        }

        try {
            DB::beginTransaction();

            $customer->name  = $request->name;
            $customer->phone = $request->phone;
            $customer->email = $request->email;

            // password dile tobei change hobe
            if ($request->filled('password')) {
                $customer->password = Hash::make($request->password);
            }

            // notun image dile purano ta muche notun ta save hobe
            if ($request->hasFile('image')) {
                $this->deleteImageFile($customer->image);
                $customer->image = $this->saveImage($request);
            }

            $customer->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Customer has been updated successfully!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'errors' => ['Something went wrong! Please try again'],
            ], 500);
        }
    }

    // Customer status Active <-> Inactive
    public function toggleStatus($id)
    {
        $customer = Customer::findOrFail($id);

        $customer->status = $customer->status == 1 ? 0 : 1;
        $customer->save();

        return response()->json([
            'success' => true,
            'message' => $customer->status == 1
                ? 'Customer has been activated!'
                : 'Customer has been deactivated!',
        ]);
    }

    public function destroy(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $customer = Customer::lockForUpdate()->findOrFail($id);

            // order thakle delete kora jabe na
            if ($customer->orders()->exists()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'This customer has existing orders and cannot be deleted!',
                ], 422);
            }

            $this->deleteImageFile($customer->image);
            $customer->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'The customer has been deleted successfully!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 500);
        }
    }

    private function messages()
    {
        return [
            'name.required'     => 'Name is Required',
            'phone.required'    => 'Phone is Required',
            'email.email'       => 'Email is invalid',
            'email.unique'      => 'This email is already used',
            'password.required' => 'Password is Required',
            'password.min'      => 'Password must be at least 6 characters',
            'image.mimes'       => 'Image should be in jpeg,jpg,png format',
            'image.max'         => 'Image size should not be more than 5MB',
            'image.uploaded'    => 'Image upload failed. File is too large for the server upload limit (php.ini)',
        ];
    }

    // ---------------- Image functions (Donate controller theke) ----------------

    // Ekta image save kore, DB te rakhar path return kore. Image na thakle '' return kore.
    private function saveImage(Request $request)
    {
        if (!$request->hasFile('image')) {
            return '';
        }

        $this->raiseMemoryLimit();

        $dir = public_path($this->uploadPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file     = $request->file('image');
        $baseName = time() . '_' . uniqid();

        // compress + convert to webp
        if ($this->convertToWebp($file, $dir . $baseName . '.webp')) {
            $finalName = $baseName . '.webp';
        } else {
            // webp convert fail hole original file ta e save hobe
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

        // palette (indexed) PNG ke truecolor e convert kora lage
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

        // boro image hole resize (choto hole kichu kora hobe na)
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

    // Boro image process korte memory beshi lage, tai memory_limit 512M er niche hole barano hoy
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

        $path = ltrim($imagePath, '/');
        if (!str_contains($path, '/')) {
            $path = 'uploads/customer/' . $path;
        }

        $file = public_path($path);
        if (file_exists($file)) {
            @unlink($file);
        }
    }
}
