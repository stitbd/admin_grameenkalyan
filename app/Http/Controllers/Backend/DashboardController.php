<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    /**
     * Instantiate a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $page_title = 'Dashboard';
        $page_description = 'Orders, revenue and customer overview';

        /* ---------- Summary cards ---------- */
        $stats = [
            'total_orders'     => DB::table('orders')->count(),
            'pending_orders'   => DB::table('orders')->where('status', 0)->count(),
            'confirmed_orders' => DB::table('orders')->where('status', 1)->count(),
            'cancelled_orders' => DB::table('orders')->where('status', 2)->count(),
            // Cancelled orders (status = 2) are excluded from all money figures
            'total_sales'      => (float) DB::table('orders')->where('status', '!=', 2)->sum('total_amount'),
            'confirmed_sales'  => (float) DB::table('orders')->where('status', 1)->sum('total_amount'),
            'total_discount'   => (float) DB::table('orders')->where('status', '!=', 2)->sum('discount'),
            'card_income'      => (float) DB::table('orders')->where('status', '!=', 2)->sum('card_charge'),
            'customers'        => DB::table('customers')->count(),
            'packages'         => DB::table('packages')->where('is_active', 1)->count(),
        ];

        /* ---------- Last 30 days (orders + sales) ---------- */
        $start = Carbon::today()->subDays(29);

        $dailyRows = DB::table('orders')
            ->selectRaw('`date` as d, COUNT(*) as cnt, SUM(total_amount) as amount')
            ->where('status', '!=', 2)
            ->where('date', '>=', $start->toDateString())
            ->groupBy('date')
            ->get()
            ->keyBy('d');

        $dailyLabels = $dailyOrders = $dailySales = [];
        for ($i = 0; $i < 30; $i++) {
            $day = $start->copy()->addDays($i);
            $key = $day->toDateString();
            $dailyLabels[] = $day->format('d M');
            $dailyOrders[] = isset($dailyRows[$key]) ? (int) $dailyRows[$key]->cnt : 0;
            $dailySales[]  = isset($dailyRows[$key]) ? (float) $dailyRows[$key]->amount : 0;
        }

        /* ---------- Last 12 months (sales) ---------- */
        $monthStart = Carbon::today()->startOfMonth()->subMonths(11);

        $monthRows = DB::table('orders')
            ->selectRaw("DATE_FORMAT(`date`, '%Y-%m') as ym, COUNT(*) as cnt, SUM(total_amount) as amount")
            ->where('status', '!=', 2)
            ->where('date', '>=', $monthStart->toDateString())
            ->groupBy('ym')
            ->get()
            ->keyBy('ym');

        $monthLabels = $monthOrders = $monthSales = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $monthStart->copy()->addMonths($i);
            $key = $m->format('Y-m');
            $monthLabels[] = $m->format('M Y');
            $monthOrders[] = isset($monthRows[$key]) ? (int) $monthRows[$key]->cnt : 0;
            $monthSales[]  = isset($monthRows[$key]) ? (float) $monthRows[$key]->amount : 0;
        }

        /* ---------- Status / order type / card purchase / gender ---------- */
        $statusData = [
            ['name' => 'Pending',   'y' => (int) $stats['pending_orders']],
            ['name' => 'Confirmed', 'y' => (int) $stats['confirmed_orders']],
            ['name' => 'Cancelled', 'y' => (int) $stats['cancelled_orders']],
        ];

        $typeCounts = DB::table('orders')
            ->selectRaw('order_type, COUNT(*) as cnt')
            ->where('status', '!=', 2)
            ->groupBy('order_type')
            ->pluck('cnt', 'order_type');

        $typeData = [
            ['name' => 'Normal package',     'y' => (int) ($typeCounts[1] ?? 0)],
            ['name' => 'Customized package', 'y' => (int) ($typeCounts[2] ?? 0)],
        ];

        $cardCounts = DB::table('orders')
            ->selectRaw('card_purchase_status, COUNT(*) as cnt')
            ->where('status', '!=', 2)
            ->groupBy('card_purchase_status')
            ->pluck('cnt', 'card_purchase_status');

        $cardData = [
            ['name' => 'Card purchased',     'y' => (int) ($cardCounts[1] ?? 0)],
            ['name' => 'Card not purchased', 'y' => (int) ($cardCounts[2] ?? 0)],
        ];

        $genderRows = DB::table('orders')
            ->selectRaw("COALESCE(gender, 'unknown') as g, COUNT(*) as cnt")
            ->where('status', '!=', 2)
            ->groupBy('g')
            ->get();

        $genderLabels = $genderRows->pluck('g')->map(fn($g) => ucfirst($g))->values();
        $genderValues = $genderRows->pluck('cnt')->map(fn($c) => (int) $c)->values();

        /* ---------- Top customers by spend ---------- */
        $topCustomers = DB::table('orders')
            ->join('customers', 'customers.id', '=', 'orders.customer_id')
            ->selectRaw('customers.name, COUNT(orders.id) as cnt, SUM(orders.total_amount) as amount')
            ->where('orders.status', '!=', 2)
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('amount')
            ->limit(5)
            ->get();

        /* ---------- Recent orders ---------- */
        $recentOrders = DB::table('orders')
            ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
            ->select(
                'orders.id',
                'orders.quick_no',
                'orders.patient_name',
                'orders.total_amount',
                'orders.status',
                'orders.order_type',
                'orders.date',
                'customers.name as customer_name'
            )
            ->orderByDesc('orders.id')
            ->limit(8)
            ->get();

        return view('backend.dashboard.index', compact(
            'page_title',
            'page_description',
            'stats',
            'dailyLabels',
            'dailyOrders',
            'dailySales',
            'monthLabels',
            'monthOrders',
            'monthSales',
            'statusData',
            'typeData',
            'cardData',
            'genderLabels',
            'genderValues',
            'topCustomers',
            'recentOrders'
        ));
    }

    public function create()
    {

        return view('backend.dashboard.index');
    }
}