{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    @can('dashboard.view')
        <style>
            .gk-dash {
                --gk-green: #0f766e;
                --gk-green-soft: #e6f4f1;
                --gk-amber: #d9822b;
                --gk-amber-soft: #fcf1e3;
                --gk-blue: #2f6fb3;
                --gk-blue-soft: #e8f0f9;
                --gk-rose: #b8456a;
                --gk-rose-soft: #f9e8ee;
                --gk-ink: #1f2d3a;
                --gk-muted: #6b7a88;
            }

            .gk-hero {
                background: linear-gradient(120deg, #0f766e 0%, #14907f 100%);
                color: #fff;
                border-radius: 12px;
                padding: 26px 30px;
                margin-bottom: 24px;
            }

            .gk-hero h3 {
                color: #fff;
                font-weight: 700;
                margin: 0 0 4px;
            }

            .gk-hero p {
                margin: 0;
                opacity: .9;
            }

            .gk-stat {
                border-radius: 12px;
                padding: 20px 22px;
                display: flex;
                align-items: center;
                gap: 16px;
                height: 100%;
            }

            .gk-stat .gk-icon {
                width: 48px;
                height: 48px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                font-weight: 700;
                background: rgba(255, 255, 255, .75);
                flex-shrink: 0;
            }

            .gk-stat .gk-value {
                font-size: 24px;
                font-weight: 700;
                color: var(--gk-ink);
                line-height: 1.2;
            }

            .gk-stat .gk-label {
                color: var(--gk-muted);
                font-size: 13px;
            }

            .gk-green {
                background: var(--gk-green-soft);
            }

            .gk-green .gk-icon {
                color: var(--gk-green);
            }

            .gk-amber {
                background: var(--gk-amber-soft);
            }

            .gk-amber .gk-icon {
                color: var(--gk-amber);
            }

            .gk-blue {
                background: var(--gk-blue-soft);
            }

            .gk-blue .gk-icon {
                color: var(--gk-blue);
            }

            .gk-rose {
                background: var(--gk-rose-soft);
            }

            .gk-rose .gk-icon {
                color: var(--gk-rose);
            }

            .gk-card {
                background: #fff;
                border-radius: 12px;
                border: 1px solid #e8edf2;
                padding: 20px 22px;
                height: 100%;
            }

            .gk-card h5 {
                font-weight: 600;
                color: var(--gk-ink);
                margin-bottom: 2px;
            }

            .gk-card .gk-sub {
                color: var(--gk-muted);
                font-size: 12.5px;
                margin-bottom: 12px;
            }

            .gk-chart {
                width: 100%;
                height: 320px;
            }

            .gk-chart-sm {
                width: 100%;
                height: 270px;
            }

            .gk-table th {
                color: var(--gk-muted);
                font-weight: 600;
                font-size: 12.5px;
                border-top: 0;
            }

            .gk-table td {
                vertical-align: middle;
                color: var(--gk-ink);
            }

            .gk-badge {
                padding: 3px 10px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
            }

            .gk-badge.pending {
                background: var(--gk-amber-soft);
                color: var(--gk-amber);
            }

            .gk-badge.confirmed {
                background: var(--gk-green-soft);
                color: var(--gk-green);
            }

            .gk-badge.cancelled {
                background: var(--gk-rose-soft);
                color: var(--gk-rose);
            }

            .gk-rank {
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background: var(--gk-green-soft);
                color: var(--gk-green);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 13px;
            }
        </style>

        <div class="gk-dash">

            {{-- Welcome --}}
            <div class="gk-hero">
                <h3>Welcome to Grameen Kalyan Dashboard</h3>
                <p>{{ now()->format('l, d F Y') }} &middot; {{ number_format($stats['total_orders']) }} orders so far,
                    {{ number_format($stats['pending_orders']) }} waiting for confirmation,
                    {{ number_format($stats['cancelled_orders']) }} cancelled.</p>
            </div>

            {{-- Stat cards --}}
            <div class="row mb-6">
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-stat gk-green">
                        <div class="gk-icon">#</div>
                        <div>
                            <div class="gk-value">{{ number_format($stats['total_orders']) }}</div>
                            <div class="gk-label">Total orders</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-stat gk-amber">
                        <div class="gk-icon">&#9203;</div>
                        <div>
                            <div class="gk-value">{{ number_format($stats['pending_orders']) }}</div>
                            <div class="gk-label">Pending orders</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-stat gk-blue">
                        <div class="gk-icon">&#2547;</div>
                        <div>
                            <div class="gk-value">&#2547; {{ number_format($stats['total_sales'], 0) }}</div>
                            <div class="gk-label">Total sales</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-stat gk-rose">
                        <div class="gk-icon">&#9786;</div>
                        <div>
                            <div class="gk-value">{{ number_format($stats['customers']) }}</div>
                            <div class="gk-label">Customers</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-stat gk-green">
                        <div class="gk-icon">&#10003;</div>
                        <div>
                            <div class="gk-value">{{ number_format($stats['confirmed_orders']) }}</div>
                            <div class="gk-label">Confirmed orders</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-stat gk-amber">
                        <div class="gk-icon">%</div>
                        <div>
                            <div class="gk-value">&#2547; {{ number_format($stats['total_discount'], 0) }}</div>
                            <div class="gk-label">Total discount given</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-stat gk-blue">
                        <div class="gk-icon">&#9873;</div>
                        <div>
                            <div class="gk-value">&#2547; {{ number_format($stats['card_income'], 0) }}</div>
                            <div class="gk-label">Health card income</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-stat gk-rose">
                        <div class="gk-icon">&#10005;</div>
                        <div>
                            <div class="gk-value">{{ number_format($stats['cancelled_orders']) }}</div>
                            <div class="gk-label">Cancelled orders</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Daily + monthly charts --}}
            <div class="row mb-6">
                <div class="col-xl-7 mb-5">
                    <div class="gk-card">
                        <h5>Orders and sales, last 30 days</h5>
                        <div class="gk-sub">Bars show order count, line shows sales amount (&#2547;)</div>
                        <div id="daily_chart" class="gk-chart"></div>
                    </div>
                </div>
                <div class="col-xl-5 mb-5">
                    <div class="gk-card">
                        <h5>Monthly sales, last 12 months</h5>
                        <div class="gk-sub">Total order amount per month (&#2547;)</div>
                        <div id="monthly_chart" class="gk-chart"></div>
                    </div>
                </div>
            </div>

            {{-- Pie charts --}}
            <div class="row mb-6">
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-card">
                        <h5>Order status</h5>
                        <div class="gk-sub">Pending, confirmed and cancelled</div>
                        <div id="status_chart" class="gk-chart-sm"></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-card">
                        <h5>Order type</h5>
                        <div class="gk-sub">Normal vs customized (cancelled excluded)</div>
                        <div id="type_chart" class="gk-chart-sm"></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-card">
                        <h5>Health card purchase</h5>
                        <div class="gk-sub">Orders with and without card</div>
                        <div id="card_chart" class="gk-chart-sm"></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-5">
                    <div class="gk-card">
                        <h5>Patients by gender</h5>
                        <div class="gk-sub">Based on order records</div>
                        <div id="gender_chart" class="gk-chart-sm"></div>
                    </div>
                </div>
            </div>

            {{-- Tables --}}
            <div class="row mb-6">
                <div class="col-xl-8 mb-5">
                    <div class="gk-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5>Recent orders</h5>
                                <div class="gk-sub mb-0">Latest 8 orders</div>
                            </div>
                            <a href="{{ url('admin/order') }}" class="btn btn-sm btn-light-primary">View all orders</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table gk-table">
                                <thead>
                                    <tr>
                                        <th>Order no</th>
                                        <th>Customer</th>
                                        <th>Patient</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th class="text-right">Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders as $order)
                                        <tr>
                                            <td><strong>{{ $order->quick_no }}</strong></td>
                                            <td>{{ $order->customer_name ?? '-' }}</td>
                                            <td>{{ $order->patient_name ?? '-' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</td>
                                            <td>{{ $order->order_type == 1 ? 'Normal' : 'Customized' }}</td>
                                            <td class="text-right">&#2547; {{ number_format($order->total_amount, 0) }}</td>
                                            <td>
                                                @if ($order->status == 1)
                                                    <span class="gk-badge confirmed">Confirmed</span>
                                                @elseif($order->status == 2)
                                                    <span class="gk-badge cancelled">Cancelled</span>
                                                @else
                                                    <span class="gk-badge pending">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-8">No orders yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 mb-5">
                    <div class="gk-card">
                        <h5>Top customers</h5>
                        <div class="gk-sub">Ranked by total order amount</div>
                        @forelse($topCustomers as $i => $c)
                            <div
                                class="d-flex align-items-center justify-content-between py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="d-flex align-items-center">
                                    <span class="gk-rank mr-3">{{ $i + 1 }}</span>
                                    <div>
                                        <div class="font-weight-bold">{{ $c->name }}</div>
                                        <div class="text-muted font-size-sm">{{ $c->cnt }}
                                            {{ $c->cnt == 1 ? 'order' : 'orders' }}</div>
                                    </div>
                                </div>
                                <div class="font-weight-bold">&#2547; {{ number_format($c->amount, 0) }}</div>
                            </div>
                        @empty
                            <div class="text-muted py-8 text-center">No customer orders yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    @endcan
@endsection

{{-- Scripts Section --}}
@section('scripts')
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script>
        var GREEN = '#0f766e',
            AMBER = '#d9822b',
            BLUE = '#2f6fb3',
            ROSE = '#b8456a';

        Highcharts.setOptions({
            chart: {
                style: {
                    fontFamily: 'inherit'
                }
            },
            credits: {
                enabled: false
            },
            title: {
                text: null
            },
            lang: {
                thousandsSep: ','
            }
        });

        /* ---------- Daily orders + sales ---------- */
        Highcharts.chart('daily_chart', {
            chart: {
                zoomType: 'x'
            },
            xAxis: {
                categories: @json($dailyLabels),
                tickInterval: 3,
                crosshair: true
            },
            yAxis: [{
                    title: {
                        text: 'Orders'
                    },
                    allowDecimals: false,
                    min: 0
                },
                {
                    title: {
                        text: 'Sales (৳)'
                    },
                    opposite: true,
                    min: 0,
                    gridLineWidth: 0
                }
            ],
            tooltip: {
                shared: true
            },
            legend: {
                align: 'center',
                verticalAlign: 'bottom'
            },
            series: [{
                    name: 'Orders',
                    type: 'column',
                    yAxis: 0,
                    color: GREEN,
                    borderRadius: 3,
                    data: @json($dailyOrders)
                },
                {
                    name: 'Sales (৳)',
                    type: 'spline',
                    yAxis: 1,
                    color: AMBER,
                    marker: {
                        radius: 3
                    },
                    data: @json($dailySales)
                }
            ]
        });

        /* ---------- Monthly sales ---------- */
        Highcharts.chart('monthly_chart', {
            chart: {
                type: 'areaspline'
            },
            xAxis: {
                categories: @json($monthLabels),
                crosshair: true
            },
            yAxis: {
                title: {
                    text: null
                },
                min: 0
            },
            legend: {
                enabled: false
            },
            tooltip: {
                pointFormat: 'Sales: <b>৳ {point.y:,.0f}</b>'
            },
            plotOptions: {
                areaspline: {
                    color: BLUE,
                    fillOpacity: 0.15,
                    marker: {
                        radius: 3
                    }
                }
            },
            series: [{
                name: 'Sales',
                data: @json($monthSales)
            }]
        });

        /* ---------- Donut helper ---------- */
        function donut(id, data, colors) {
            Highcharts.chart(id, {
                chart: {
                    type: 'pie'
                },
                tooltip: {
                    pointFormat: '<b>{point.y}</b> orders ({point.percentage:.1f}%)'
                },
                plotOptions: {
                    pie: {
                        innerSize: '62%',
                        colors: colors,
                        borderWidth: 2,
                        dataLabels: {
                            enabled: false
                        },
                        showInLegend: true
                    }
                },
                legend: {
                    align: 'center',
                    verticalAlign: 'bottom'
                },
                series: [{
                    name: 'Orders',
                    data: data
                }]
            });
        }

        donut('status_chart', @json($statusData), [AMBER, GREEN, ROSE]);
        donut('type_chart', @json($typeData), [GREEN, BLUE]);
        donut('card_chart', @json($cardData), [ROSE, '#b9c4cf']);

        /* ---------- Gender ---------- */
        Highcharts.chart('gender_chart', {
            chart: {
                type: 'bar'
            },
            xAxis: {
                categories: @json($genderLabels)
            },
            yAxis: {
                title: {
                    text: null
                },
                allowDecimals: false,
                min: 0
            },
            legend: {
                enabled: false
            },
            tooltip: {
                pointFormat: '<b>{point.y}</b> orders'
            },
            plotOptions: {
                bar: {
                    colorByPoint: true,
                    colors: [ROSE, BLUE, AMBER, '#9aa6b2'],
                    borderRadius: 3,
                    dataLabels: {
                        enabled: true
                    }
                }
            },
            series: [{
                name: 'Orders',
                data: @json($genderValues)
            }]
        });
    </script>
@endsection
