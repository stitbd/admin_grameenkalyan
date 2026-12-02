<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Settings;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:package-order.view')->only(['index']);
        $this->middleware('permission:package-order.create')->only(['create', 'store']);
        $this->middleware('permission:package-order.edit')->only(['edit', 'update']);
        $this->middleware('permission:package-order.delete')->only(['destroy']);
    }

    public function index()
    {
        $from = now()->startOfMonth()->toDateString();
        $to   = now()->endOfMonth()->toDateString();

        return view('backend.order.index', compact('from', 'to'));
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $from          = $request->from ?: now()->startOfMonth()->toDateString();
            $to            = $request->to   ?: now()->endOfMonth()->toDateString();
            $q             = trim($request->q ?? '');
            $status        = $request->status;
            $paymentStatus = $request->payment_status;
            $orderType     = $request->order_type;

            $query = Order::with('customer:id,name,phone,email')
                ->select('orders.*')
                ->selectSub(
                    DB::table('payments')
                        ->selectRaw('COALESCE(MIN(status), 0)')
                        ->whereColumn('payments.order_id', 'orders.id'),
                    'payment_status'
                )
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('quick_no', 'like', "%{$q}%")
                            ->orWhere('patient_name', 'like', "%{$q}%")
                            ->orWhereHas('customer', function ($c) use ($q) {
                                $c->where('name', 'like', "%{$q}%")
                                    ->orWhere('phone', 'like', "%{$q}%")
                                    ->orWhere('email', 'like', "%{$q}%");
                            });
                    });
                })
                ->when($status !== null && $status !== '', fn($x) => $x->where('status', $status))
                ->when($orderType !== null && $orderType !== '', fn($x) => $x->where('order_type', $orderType))
                ->when($paymentStatus !== null && $paymentStatus !== '', function ($x) use ($paymentStatus) {
                    $x->whereRaw(
                        '(SELECT COALESCE(MIN(status), 0) FROM payments WHERE payments.order_id = orders.id) = ?',
                        [(int) $paymentStatus]
                    );
                })
                ->whereDate('date', '>=', $from)
                ->whereDate('date', '<=', $to);

            // Footer total (puro filtered data-r)
            $sum = Order::query()
                ->whereIn('id', (clone $query)->reorder()->select('orders.id'))
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN order_type = 2 THEN subtotal + doctor_charge ELSE subtotal END), 0) AS subtotal,
                    COALESCE(SUM(discount), 0) AS discount,
                    COALESCE(SUM(card_charge), 0) AS card_charge,
                    COALESCE(SUM(total_amount), 0) AS total
                ")->first();

            // Default: latest first
            if (!$request->filled('order')) {
                $query->orderBy('orders.id', 'desc');
            }

            return DataTables::of($query)
                ->addColumn('display_subtotal', function ($row) {
                    return $row->order_type == 1
                        ? $row->subtotal
                        : $row->subtotal + $row->doctor_charge;
                })
                ->addColumn('customer_name', fn($row) => $row->customer ? $row->customer->name : 'N/A')
                ->addColumn('customer_phone', fn($row) => $row->customer ? $row->customer->phone : 'N/A')
                ->addColumn('customer_email', fn($row) => $row->customer ? $row->customer->email : 'N/A')
                ->addColumn('type', function ($row) {
                    return $row->order_type == 2
                        ? '<span class="badge badge-primary">Customize Package</span>'
                        : '<span class="badge badge-secondary">Normal Package</span>';
                })
                ->addColumn('payment', function ($row) {
                    return (int) $row->payment_status === 1
                        ? '<span class="badge badge-success">Paid</span>'
                        : '<span class="badge badge-danger">Unpaid</span>';
                })
                ->addColumn('status_badge', function ($row) {
                    if ((int) $row->status === 1) {
                        return '<span class="badge badge-success">Confirmed</span>';
                    } elseif ((int) $row->status === 2) {
                        return '<span class="badge badge-danger">Cancelled</span>';
                    }
                    return '<span class="badge badge-warning">Pending</span>';
                })

                ->addColumn('action', function ($row) {
                    $canEdit = auth()->user()->can('package-order.edit');

                    $html = '<div class="d-flex">
                <button type="button" class="btn btn-sm btn-info mr-1 btn-view-order"
                    data-url="/admin/order/' . $row->id . '" title="View">
                    <i class="fa fa-eye"></i>
                </button>';

                    if ($canEdit) {
                        $html .= '<button type="button" class="btn btn-sm btn-success btn-update-status"
                                    data-id="' . $row->id . '"
                                    data-status="' . (int) $row->status . '"
                                    data-payment="' . (int) $row->payment_status . '">
                                    Update Status
                                </button>';
                    }

                    return $html . '</div>';
                })
                ->rawColumns(['type', 'payment', 'display_subtotal', 'status_badge', 'action', 'customer_name', 'customer_phone', 'customer_email'])
                ->with('totals', [
                    'subtotal'    => number_format($sum->subtotal, 2),
                    'discount'    => number_format($sum->discount, 2),
                    'card_charge' => number_format($sum->card_charge, 2),
                    'total'       => number_format($sum->total, 2),
                ])
                ->make(true);
        }
    }

    public function printList(Request $request)
    {
        $from          = $request->from ?: now()->startOfMonth()->toDateString();
        $to            = $request->to   ?: now()->endOfMonth()->toDateString();
        $q             = trim($request->q ?? '');
        $status        = $request->status;
        $paymentStatus = $request->payment_status;
        $orderType     = $request->order_type;

        $rows = Order::with('customer:id,name,phone,email')
            ->select('orders.*')
            ->selectSub(
                DB::table('payments')
                    ->selectRaw('COALESCE(MIN(status), 0)')
                    ->whereColumn('payments.order_id', 'orders.id'),
                'payment_status'
            )
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('quick_no', 'like', "%{$q}%")
                        ->orWhere('patient_name', 'like', "%{$q}%")
                        ->orWhereHas('customer', function ($c) use ($q) {
                            $c->where('name', 'like', "%{$q}%")
                                ->orWhere('phone', 'like', "%{$q}%")
                                ->orWhere('email', 'like', "%{$q}%");
                        });
                });
            })
            ->when($status !== null && $status !== '', fn($x) => $x->where('status', $status))
            ->when($orderType !== null && $orderType !== '', fn($x) => $x->where('order_type', $orderType))
            ->when($paymentStatus !== null && $paymentStatus !== '', function ($x) use ($paymentStatus) {
                $x->whereRaw(
                    '(SELECT COALESCE(MIN(status), 0) FROM payments WHERE payments.order_id = orders.id) = ?',
                    [(int) $paymentStatus]
                );
            })
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to)
            ->orderBy('orders.id', 'desc')
            ->get();

        foreach ($rows as $r) {
            $r->display_subtotal = $r->order_type == 2
                ? $r->subtotal + $r->doctor_charge
                : $r->subtotal;
        }

        $totals = [
            'subtotal'    => $rows->sum('display_subtotal'),
            'discount'    => $rows->sum('discount'),
            'card_charge' => $rows->sum('card_charge'),
            'total'       => $rows->sum('total_amount'),
        ];

        $isPdf = false;
        $setting = Settings::first();
        return view('backend.order.print', compact('rows', 'totals', 'from', 'to', 'isPdf', 'setting'));
    }

    public function pdfList(Request $request)
    {
        $from          = $request->from ?: now()->startOfMonth()->toDateString();
        $to            = $request->to   ?: now()->endOfMonth()->toDateString();
        $q             = trim($request->q ?? '');
        $status        = $request->status;
        $paymentStatus = $request->payment_status;
        $orderType     = $request->order_type;

        $rows = Order::with('customer:id,name,phone,email')
            ->select('orders.*')
            ->selectSub(
                DB::table('payments')
                    ->selectRaw('COALESCE(MIN(status), 0)')
                    ->whereColumn('payments.order_id', 'orders.id'),
                'payment_status'
            )
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('quick_no', 'like', "%{$q}%")
                        ->orWhere('patient_name', 'like', "%{$q}%")
                        ->orWhereHas('customer', function ($c) use ($q) {
                            $c->where('name', 'like', "%{$q}%")
                                ->orWhere('phone', 'like', "%{$q}%")
                                ->orWhere('email', 'like', "%{$q}%");
                        });
                });
            })
            ->when($status !== null && $status !== '', fn($x) => $x->where('status', $status))
            ->when($orderType !== null && $orderType !== '', fn($x) => $x->where('order_type', $orderType))
            ->when($paymentStatus !== null && $paymentStatus !== '', function ($x) use ($paymentStatus) {
                $x->whereRaw(
                    '(SELECT COALESCE(MIN(status), 0) FROM payments WHERE payments.order_id = orders.id) = ?',
                    [(int) $paymentStatus]
                );
            })
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to)
            ->orderBy('orders.id', 'desc')
            ->get();

        foreach ($rows as $r) {
            $r->display_subtotal = $r->order_type == 2
                ? $r->subtotal + $r->doctor_charge
                : $r->subtotal;
        }

        $totals = [
            'subtotal'    => $rows->sum('display_subtotal'),
            'discount'    => $rows->sum('discount'),
            'card_charge' => $rows->sum('card_charge'),
            'total'       => $rows->sum('total_amount'),
        ];

        $isPdf = true;

        $setting = Settings::first();

        $pdf = Pdf::loadView('backend.order.print', compact('rows', 'totals', 'from', 'to', 'isPdf', 'setting'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('order-list-' . now()->format('Ymd-His') . '.pdf');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'         => 'required|in:0,1,2',
            'payment_status' => 'required|in:0,1',
        ]);

        $order = Order::findOrFail($id);

        // Payment row ache kina check
        $hasPayment = DB::table('payments')->where('order_id', $id)->exists();

        if (!$hasPayment && (int) $request->payment_status === 1) {
            return response()->json([
                'success' => false,
                'message' => 'No payment record found for this order!',
            ], 422);
        }

        // Order status update
        $order->status = $request->status;
        $order->save();

        // Payment status update
        DB::table('payments')
            ->where('order_id', $id)
            ->update(['status' => $request->payment_status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!',
        ]);
    }

    public function show($id)
    {
        $order   = Order::findOrFail($id);
        $setting = Settings::first();

        // Customize package (order_type 2)
        if ($order->order_type == 2) {
            $order->load(['customer', 'healthCenter', 'payments']);

            $customizeDetails = DB::table('customize_package_order_details as d')
                ->join('test_names as t', 't.id', '=', 'd.test_id')
                ->where('d.order_id', $order->id)
                ->select('d.*', 't.name as test_name')
                ->orderBy('d.id')
                ->get();

            $paidAmount = $order->payments->where('status', 1)->sum('amount');

            return view('backend.order.show_custom', compact('order', 'paidAmount', 'setting', 'customizeDetails'));
        }

        // Normal package
        $order->load(['customer', 'healthCenter', 'details.package.details.test', 'payments']);

        $paidAmount = $order->payments->where('status', 1)->sum('amount');

        return view('backend.order.show', compact('order', 'paidAmount', 'setting'));
    }

    public function report(Request $request)
    {
        $from          = $request->from ?: now()->startOfMonth()->toDateString();
        $to            = $request->to   ?: now()->endOfMonth()->toDateString();
        $customerId    = $request->customer_id;
        $status        = $request->status;
        $paymentStatus = $request->payment_status;
        $orderType     = $request->order_type;

        $customers = DB::table('customers')
            ->select('id', 'name', 'phone')
            ->orderBy('name')
            ->get();

        $rows = Order::with('customer:id,name,phone,email')
            ->select('orders.*')
            ->selectSub(
                DB::table('payments')
                    ->selectRaw('COALESCE(MIN(status), 0)')
                    ->whereColumn('payments.order_id', 'orders.id'),
                'payment_status'
            )
            ->when($customerId !== null && $customerId !== '', fn($x) => $x->where('customer_id', $customerId))
            ->when($status !== null && $status !== '', fn($x) => $x->where('status', $status))
            ->when($orderType !== null && $orderType !== '', fn($x) => $x->where('order_type', $orderType))
            ->when($paymentStatus !== null && $paymentStatus !== '', function ($x) use ($paymentStatus) {
                $x->whereRaw(
                    '(SELECT COALESCE(MIN(status), 0) FROM payments WHERE payments.order_id = orders.id) = ?',
                    [(int) $paymentStatus]
                );
            })
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to)
            ->orderBy('orders.id', 'desc')
            ->get();

        foreach ($rows as $r) {
            $r->display_subtotal = $r->order_type == 2
                ? $r->subtotal + $r->doctor_charge
                : $r->subtotal;
        }

        $totals = [
            'subtotal'    => $rows->sum('display_subtotal'),
            'discount'    => $rows->sum('discount'),
            'card_charge' => $rows->sum('card_charge'),
            'total'       => $rows->sum('total_amount'),
        ];

        return view('backend.order.report', compact(
            'from',
            'to',
            'customers',
            'rows',
            'totals',
            'customerId',
            'status',
            'paymentStatus',
            'orderType'
        ));
    }

    public function destroy($id)
    {
        // order_details and payments are removed by ON DELETE CASCADE
        Order::findOrFail($id)->delete();
        return back()->with('success', 'The order has been deleted successfully!');
    }
}
