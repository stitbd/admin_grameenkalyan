<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\CustomerOtpMail;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Payment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CustomerAuthController extends Controller
{
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $customer = Customer::where('email', $request->email)->first();

        // Email exist kore kina leak na korar jonno same response
        if ($customer) {
            $otp = (string) random_int(100000, 999999);

            $customer->forceFill([
                'otp_hash'        => Hash::make($otp),
                'otp_attempts'    => 0,
                'otp_expires_at'  => now()->addMinutes(10),
                'otp_verified_at' => null,
            ])->save();

            Mail::to($customer->email)->send(new CustomerOtpMail($otp));
        }

        return response()->json([
            'success' => true,
            'message' => 'If this email is registered, an OTP has been sent.',
        ], 200);
    }

    // Step 2: OTP verify kora
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $customer = Customer::where('email', $request->email)->first();

        if (
            !$customer ||
            !$customer->otp_hash ||
            !$customer->otp_expires_at ||
            $customer->otp_expires_at->isPast()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'OTP expired or invalid. Please request a new one.',
            ], 422);
        }

        if ($customer->otp_attempts >= 5) {
            $this->clearOtp($customer);
            return response()->json([
                'success' => false,
                'message' => 'Too many wrong attempts. Please request a new OTP.',
            ], 429);
        }

        if (!Hash::check($request->otp, $customer->otp_hash)) {
            $customer->increment('otp_attempts');
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP.',
            ], 422);
        }

        $customer->forceFill(['otp_verified_at' => now()])->save();

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully.',
        ], 200);
    }

    // Step 3: Notun password set kora
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'otp'      => 'required|digits:6',
            'password' => 'required|string|min:5|confirmed', // password_confirmation lagbe
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $customer = Customer::where('email', $request->email)->first();

        if (
            !$customer ||
            !$customer->otp_hash ||
            !$customer->otp_verified_at ||
            !$customer->otp_expires_at ||
            $customer->otp_expires_at->isPast() ||
            !Hash::check($request->otp, $customer->otp_hash)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'OTP not verified or expired. Please try again.',
            ], 422);
        }

        $customer->password = Hash::make($request->password);
        $customer->save();

        $this->clearOtp($customer);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully.',
        ], 200);
    }

    // OTP field gula reset kora
    private function clearOtp(Customer $customer): void
    {
        $customer->forceFill([
            'otp_hash'        => null,
            'otp_attempts'    => 0,
            'otp_expires_at'  => null,
            'otp_verified_at' => null,
        ])->save();
    }
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:customers,email',
            'phone'    => 'nullable|string',
            'password' => 'required|string|min:5',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(), // prothom error message
                'errors'  => $validator->errors(),          // field-wise sob error
            ], 422);
        }

        $validated = $validator->validated();

        $customer = Customer::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        $token = auth('customer')->login($customer);

        return response()->json([
            'success'        => true,
            'message'        => 'Registration successful.',
            'token'          => $token,
            'customer'       => $customer,
            'has_valid_card' => false,
        ], 201);
    }
    public function login(Request $request)
    {

        $customer = Customer::Where('email', $request->email)
            ->first();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer not found.',
            ], 404);
        }

        if (empty($customer->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password not set. Please set your password first.',
            ], 401);
        }

        if (!Hash::check($request->password, $customer->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid phone/email or password.',
            ], 401);
        }

        $token = auth('customer')->login($customer);
        $cards = CustomerCard::where('customer_id', $customer->id)->get();
        $activeCard = $cards->firstWhere('status', 1);
        $hasValidCard = false;
        if ($activeCard) {
            if (Carbon::parse($activeCard->expires_at)->gte(now()->startOfDay())) {
                $hasValidCard = true;
            }
        }
        // Valid card check
        // $hasValidCard = CustomerCard::where('customer_id', $customer->id)
        //     ->whereDate('expires_at', '>=', now()->toDateString())
        //     ->exists();

        return response()->json([
            'success'        => true,
            'message'        => 'Login successful.',
            'token'          => $token,
            'customer'       => $customer,
            'has_valid_card' => $hasValidCard,
        ], 200);
    }

    public function profile()
    {
        $customer = auth('customer')->user();

        // Always only ONE active card (latest one)
        $activeCard = CustomerCard::where('customer_id', $customer->id)
            ->where('status', 1)
            ->latest('id')
            ->first();

        $hasValidCard = false;
        if ($activeCard && Carbon::parse($activeCard->expires_at)->gte(now()->startOfDay())) {
            $hasValidCard = true;
        }

        // Active card information (single object or null)
        $activeCardData = null;
        if ($activeCard) {
            $activeCardData = [
                'id'         => $activeCard->id,
                'card_no'    => $activeCard->card_no ?? null,
                'status'     => $activeCard->status,
                'issued_at'  => $activeCard->issued_at ?? $activeCard->created_at,
                'expires_at' => $activeCard->expires_at,
                'is_valid'   => $hasValidCard,
                'days_left'  => $hasValidCard
                    ? now()->startOfDay()->diffInDays(Carbon::parse($activeCard->expires_at)->startOfDay())
                    : 0,
            ];
        }

        // Normal packages: distinct package_id from order_details (order_type = 1)
        $normalPackageCount = OrderDetails::whereHas('order', function ($q) use ($customer) {
            $q->where('customer_id', $customer->id)
                ->where('order_type', 1)
                ->whereDate('expire_date', '>=', now()->startOfDay());
        })
            ->distinct('package_id')
            ->count('package_id');

        // Customize packages: each order_type = 2 order counts as one package
        $customizePackageCount = Order::where('customer_id', $customer->id)
            ->where('order_type', 2)
            ->whereDate('expire_date', '>=', now()->startOfDay())
            ->count();

        $totalPackagePurchased = Order::where('customer_id', $customer->id)->count();

        $totalSpent = (float) Payment::where('customer_id', $customer->id)
            ->where('status', 1)
            ->sum('amount');

        $lastPurchaseDate = Order::where('customer_id', $customer->id)->max('date');

        // 0 = pending, 1 = confirmed, 2 = cancelled
        $statusLabels = [
            0 => 'pending',
            1 => 'confirmed',
            2 => 'cancelled',
        ];

        // Normal package purchases (order_type = 1)
        $normalPurchases = Order::where('customer_id', $customer->id)
            ->where('order_type', 1)
            ->with(['details.package'])
            ->latest('created_at')
            ->get()
            ->map(function ($order) use ($statusLabels) {
                return [
                    'order_id'      => $order->id,
                    'quick_no'      => $order->quick_no,
                    'order_type'    => $order->order_type,
                    'date'          => $order->date,
                    'expire_date'   => $order->expire_date,
                    'status'        => $order->status,
                    'status_label'  => $statusLabels[$order->status] ?? 'unknown',
                    'patient_name'  => $order->patient_name,
                    'subtotal'      => $order->subtotal,
                    'discount'      => $order->discount,
                    'card_charge'   => $order->card_charge,
                    'doctor_charge' => $order->doctor_charge,
                    'total_amount'  => $order->total_amount,
                    'items'         => $order->details->map(fn($d) => [
                        'package_id'   => $d->package_id,
                        'package_name' => optional($d->package)->name,
                        'price'        => $d->price,
                        'discount'     => $d->discount,
                        'final_price'  => $d->final_price,
                    ])->values(),
                ];
            })->values();

        // Customize package purchases (order_type = 2)
        $customizePurchases = Order::where('customer_id', $customer->id)
            ->where('order_type', 2)
            ->with(['customizeDetails.test'])
            ->latest('created_at')
            ->get()
            ->map(function ($order) use ($statusLabels) {
                return [
                    'order_id'      => $order->id,
                    'quick_no'      => $order->quick_no,
                    'order_type'    => $order->order_type,
                    'date'          => $order->date,
                    'expire_date'   => $order->expire_date,
                    'status'        => $order->status,
                    'status_label'  => $statusLabels[$order->status] ?? 'unknown',
                    'patient_name'  => $order->patient_name,
                    'subtotal'      => $order->subtotal,
                    'discount'      => $order->discount,
                    'card_charge'   => $order->card_charge,
                    'doctor_charge' => $order->doctor_charge,
                    'total_amount'  => $order->total_amount,
                    'items'         => $order->customizeDetails->map(fn($d) => [
                        'test_id'     => $d->test_id,
                        'test_name'   => optional($d->test)->name,
                        'price'       => $d->price,
                        'discount'    => $d->discount,
                        'final_price' => $d->final_price,
                    ])->values(),
                ];
            })->values();

        return response()->json([
            'success' => true,
            'message' => 'Customer profile retrieved successfully.',
            'data' => $customer,
            'has_valid_card' => $hasValidCard,
            'active_card' => $activeCardData,
            'total_purchased' => $totalPackagePurchased,
            'normal_package_count' => $normalPackageCount,
            'customize_package_count' => $customizePackageCount,
            'totalSpent' => $totalSpent,
            'lastPurchaseDate' => $lastPurchaseDate,
            'normal_purchases' => $normalPurchases,
            'customize_purchases' => $customizePurchases,
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $customer = auth('customer')->user();

        $validator = Validator::make($request->all(), [
            'name'  => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
        ], [
            'email.email'    => 'Email is invalid',
            'email.unique'   => 'This email is already used',
            'image.mimes'    => 'Image should be in jpeg,jpg,png format',
            'image.max'      => 'Image size should not be more than 5MB',
            'image.uploaded' => 'Image upload failed. File is too large for the server upload limit (php.ini)',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors()->all(),
            ], 422);
        }

        $uploadPath   = '/uploads/customer/';
        $webpQuality  = 80;     // 0-100
        $maxDimension = 1920;   // boro image hole longest side ei size e namano hobe
        $newImagePath = null;   // DB fail hole ei file delete korbo

        try {
            DB::beginTransaction();

            $oldImage = $customer->image;

            // null/empty hole ager value thakbe
            $customer->name  = $request->filled('name')  ? $request->name  : $customer->name;
            $customer->phone = $request->filled('phone') ? $request->phone : $customer->phone;
            $customer->email = $request->filled('email') ? $request->email : $customer->email;

            if ($request->hasFile('image')) {

                // memory_limit 512M er niche hole barano
                $limit = ini_get('memory_limit');
                if ($limit !== '-1') {
                    $bytes = (int) $limit;
                    switch (strtoupper(substr($limit, -1))) {
                        case 'G':
                            $bytes *= 1024 * 1024 * 1024;
                            break;
                        case 'M':
                            $bytes *= 1024 * 1024;
                            break;
                        case 'K':
                            $bytes *= 1024;
                            break;
                    }
                    if ($bytes < 512 * 1024 * 1024) {
                        @ini_set('memory_limit', '512M');
                    }
                }

                $dir = public_path($uploadPath);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }

                $file        = $request->file('image');
                $baseName    = time() . '_' . uniqid();
                $realPath    = $file->getRealPath();
                $mime        = $file->getMimeType();
                $destination = $dir . $baseName . '.webp';
                $saved       = false;

                // compress + convert to webp
                if (function_exists('imagewebp')) {
                    $image = match ($mime) {
                        'image/jpeg' => @imagecreatefromjpeg($realPath),
                        'image/png'  => @imagecreatefrompng($realPath),
                        'image/webp' => @imagecreatefromwebp($realPath),
                        default      => null,
                    };

                    if ($image) {
                        // palette (indexed) PNG ke truecolor e convert
                        if (!imageistruecolor($image)) {
                            imagepalettetotruecolor($image);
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
                                    imagedestroy($image);
                                    $image = $rotated;
                                }
                            }
                        }

                        // boro image hole resize (choto hole kichu hobe na)
                        $width  = imagesx($image);
                        $height = imagesy($image);
                        if ($width > $maxDimension || $height > $maxDimension) {
                            $ratio     = min($maxDimension / $width, $maxDimension / $height);
                            $newWidth  = (int) round($width * $ratio);
                            $newHeight = (int) round($height * $ratio);

                            $resized = imagecreatetruecolor($newWidth, $newHeight);
                            imagealphablending($resized, false);
                            imagesavealpha($resized, true);
                            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                            imagedestroy($image);
                            $image = $resized;
                        }

                        // PNG transparency thik rakha
                        imagealphablending($image, false);
                        imagesavealpha($image, true);

                        $saved = imagewebp($image, $destination, $webpQuality);

                        imagedestroy($image);

                        if (!$saved && file_exists($destination)) {
                            @unlink($destination);
                        }
                    }
                }

                if ($saved) {
                    $finalName = $baseName . '.webp';
                } else {
                    // webp convert fail hole original file ta e save
                    $finalName = $baseName . '.' . $file->getClientOriginalExtension();
                    $file->move($dir, $finalName);
                }

                $newImagePath    = $uploadPath . $finalName;
                $customer->image = $newImagePath;
            }

            $customer->save();

            DB::commit();

            // commit hoyar por purano image delete
            if ($newImagePath && $oldImage) {
                $oldPath = ltrim($oldImage, '/');
                if (!str_contains($oldPath, '/')) {
                    $oldPath = 'uploads/customer/' . $oldPath;
                }
                if (file_exists(public_path($oldPath))) {
                    @unlink(public_path($oldPath));
                }
            }

            // image url banano
            $imageUrl = null;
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
                'success'   => true,
                'message'   => 'Profile updated successfully.',
                'data'      => $customer->fresh(),
                'image_url' => $imageUrl,
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();

            // DB save fail hole notun upload howa file muche felo
            if ($newImagePath && file_exists(public_path($newImagePath))) {
                @unlink(public_path($newImagePath));
            }

            \Log::error('updateProfile error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again',
            ], 500);
        }
    }

    // Customer Logout
    public function logout()
    {
        auth('customer')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful.',
        ], 200);
    }

    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $exists = Customer::where('email', $request->email)->exists();

        return response()->json([
            'exists' => $exists, // true / false
        ], 200);
    }
}
