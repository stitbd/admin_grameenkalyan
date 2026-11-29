<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerCard;
use App\Models\CustomizePackageOrderDetails;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Payment;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderApiController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $last    = Order::lockForUpdate()->max('id') + 1;
            $quickNo = 'ORD-' . str_pad($last, 6, '0', STR_PAD_LEFT);

            $subtotal = collect($request->items)->sum('price');
            $discount = collect($request->items)->sum('discount');
            $customer = Customer::where('email', $request->email)->first();

            if (!$customer) {
                $customer = Customer::create([
                    'name'     => $request->name,
                    'phone'    => $request->phone,
                    'email'    => $request->email,
                    'password' => bcrypt($request->password),
                ]);
            }

            if ($request->order_type == 1) {
                $paymentAmount = $subtotal - $discount + $request->card_charge;


                $order = Order::create([
                    'quick_no'          => $quickNo,
                    'customer_id'       => $customer->id,
                    'health_center_id'  => $request->health_center_id,
                    'patient_name'      => $request->patient_name,
                    'gender'            => $request->gender,
                    'blood_group'       => $request->blood_group,
                    'preferred_date'    => $request->preferred_date,
                    'total_qty'         => count($request->items),
                    'subtotal'          => $subtotal,
                    'discount'          => $discount,
                    'card_charge'       => $request->card_charge,
                    'total_amount'      => $subtotal - $discount + $request->card_charge,
                    'date'              => now()->toDateString(),
                    'expire_date'       => now()->addMonths(6)->toDateString(),
                    'note'              => $request->note,
                    'status'            => 0,
                    'order_type'        => $request->order_type,
                    'card_purchase_status'   => $request->card_purchase_status,
                    'doctor_charge'   => $request->doctor_charge,
                ]);
                foreach ($request->items as $item) {
                    $itemDiscount = $item['discount'] ?? 0;

                    OrderDetails::create([
                        'order_id'         => $order->id,
                        'package_id'       => $item['package_id'],
                        'price'            => $item['price'],
                        'discount'         => $itemDiscount,
                        'final_price'      => $item['price'] - $itemDiscount,
                    ]);
                }

                Payment::create([
                    'customer_id'    => $customer->id,
                    'order_id'       => $order->id,
                    'payment_method' => $request->payment_method,
                    'amount'         => $paymentAmount,
                    'status'         => 0,
                    'date'           => now()->toDateString(),
                ]);

                // Card create / renew
                if ((int) $request->card_purchase_status === 1) {
                    // আগের সব card inactive
                    CustomerCard::where('customer_id', $customer->id)->update(['status' => 0]);

                    // নতুন card
                    CustomerCard::create([
                        'customer_id' => $customer->id,
                        'order_id'    => $order->id,
                        'card_no'     => $request->card_no ?? strtoupper(Str::random(10)),
                        'issued_at'   => now()->toDateString(),
                        'expires_at'  => now()->addMonths(6)->toDateString(),
                        'status'      => 1,
                    ]);
                }
            } else {
                $paymentAmount = $subtotal - $discount + $request->card_charge + $request->doctor_charge;
                $expireDate = $request->card_purchase_status == 2
                    ? now()->addMonth()->toDateString()
                    : now()->addMonths(6)->toDateString();
                $order = Order::create([
                    'quick_no'          => $quickNo,
                    'customer_id'       => $customer->id,
                    'health_center_id'  => $request->health_center_id,
                    'patient_name'      => $request->patient_name,
                    'gender'            => $request->gender,
                    'blood_group'       => $request->blood_group,
                    'preferred_date'    => $request->preferred_date,
                    'total_qty'         => count($request->items),
                    'subtotal'          => $subtotal,
                    'discount'          => $discount,
                    'card_charge'       => $request->card_charge,
                    'total_amount'      => $subtotal - $discount + $request->card_charge + $request->doctor_charge,
                    'date'              => now()->toDateString(),
                    'expire_date'       => $expireDate,
                    'note'              => $request->note,
                    'status'            => 0,
                    'order_type'             => $request->order_type,
                    'card_purchase_status'   => $request->card_purchase_status,
                    'doctor_charge'   => $request->doctor_charge,
                ]);
                foreach ($request->items as $item) {
                    $itemDiscount = $item['discount'] ?? 0;

                    CustomizePackageOrderDetails::create([
                        'order_id'         => $order->id,
                        'test_id'          => $item['test_id'],
                        'price'            => $item['price'],
                        'discount'         => $itemDiscount,
                        'final_price'      => $item['price'] - $itemDiscount,
                    ]);
                }

                Payment::create([
                    'customer_id'    => $customer->id,
                    'order_id'       => $order->id,
                    'payment_method' => $request->payment_method,
                    'amount'         => $paymentAmount,
                    'status'         => 0,
                    'date'           => now()->toDateString(),
                ]);

                if ((int) $request->card_purchase_status === 1) {
                    // আগের সব card inactive
                    CustomerCard::where('customer_id', $customer->id)->update(['status' => 0]);

                    // নতুন card
                    CustomerCard::create([
                        'customer_id' => $customer->id,
                        'order_id'    => $order->id,
                        'card_no'     => $request->card_no ?? strtoupper(Str::random(10)),
                        'issued_at'   => now()->toDateString(),
                        'expires_at'  => now()->addMonths(6)->toDateString(),
                        'status'      => 1,
                    ]);
                }
            }


            DB::commit();
            // return response()->json([
            //     'success'  => true,
            //     'message'  => 'Order saved successfully.',
            //     'quick_no' => $quickNo,
            // ], 201);
            // Commit er por invoice data banano
            $order->load(['customer', 'healthCenter', 'payments']);
            $setting = Settings::first();

            $paidAmount = $order->payments->where('status', 1)->sum('amount');
            $dueAmount  = max($order->total_amount - $paidAmount, 0);

            if ((int) $order->order_type === 2) {
                // Customize package items
                $items = DB::table('customize_package_order_details as d')
                    ->join('test_names as t', 't.id', '=', 'd.test_id')
                    ->where('d.order_id', $order->id)
                    ->select('d.id', 'd.test_id', 't.name as test_name', 'd.price', 'd.discount', 'd.final_price')
                    ->orderBy('d.id')
                    ->get();
            } else {
                // Normal package items
                $order->load('details.package.details.test');

                $items = $order->details->map(fn($d) => [
                    'id'           => $d->id,
                    'package_id'   => $d->package_id,
                    'package_name' => $d->package?->name,
                    'price'        => $d->price,
                    'discount'     => $d->discount,
                    'final_price'  => $d->final_price,
                    'tests'        => $d->package?->details->map(fn($pd) => [
                        'id'   => $pd->test?->id,
                        'name' => $pd->test?->name,
                    ])->values() ?? [],
                ])->values();
            }

            return response()->json([
                'success'  => true,
                'message'  => 'Order saved successfully.',
                'quick_no' => $quickNo,
                'invoice'  => [
                    'id'              => $order->id,
                    'quick_no'        => $order->quick_no,
                    'order_type'      => (int) $order->order_type,
                    'order_type_name' => $order->order_type == 2 ? 'Customize Package' : 'Normal Package',
                    'status'          => $order->status,
                    'date'            => $order->date,
                    'expire_date'     => $order->expire_date,
                    'preferred_date'  => $order->preferred_date,
                    'note'            => $order->note,

                    'patient' => [
                        'name'        => $order->patient_name,
                        'gender'      => $order->gender,
                        'blood_group' => $order->blood_group,
                    ],

                    'customer' => [
                        'id'    => $order->customer?->id,
                        'name'  => $order->customer?->name,
                        'phone' => $order->customer?->phone,
                        'email' => $order->customer?->email,
                    ],

                    'health_center' => $order->healthCenter,

                    'summary' => [
                        'total_qty'     => $order->total_qty,
                        'subtotal'      => $order->subtotal,
                        'discount'      => $order->discount,
                        'card_charge'   => $order->card_charge,
                        'doctor_charge' => $order->doctor_charge,
                        'total_amount'  => $order->total_amount,
                        'paid_amount'   => $paidAmount,
                        'due_amount'    => $dueAmount,
                    ],

                    'payments' => $order->payments->map(fn($p) => [
                        'id'             => $p->id,
                        'payment_method' => $p->payment_method,
                        'amount'         => $p->amount,
                        'status'         => $p->status,
                        'date'           => $p->date,
                    ])->values(),

                    'items'   => $items,
                    'setting' => $setting,
                ],
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.' . $e,
            ], 500);
        }
    }
}