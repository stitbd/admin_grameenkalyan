{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    @parent
    <style>
        .content-wrapper {
            max-width: none !important;
            min-width: 0;
            overflow-x: hidden;
        }

        .content-wrapper>.content,
        .content-wrapper>.content-header,
        .content-wrapper .container,
        .content-wrapper .container-lg,
        .content-wrapper .container-xl,
        .content-wrapper .container-xxl,
        .content-wrapper .container-fluid {
            max-width: 100% !important;
            width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
        }

        .content-wrapper .content .row {
            margin-left: 0;
            margin-right: 0;
        }

        .content-wrapper .content [class*="col-"] {
            padding-left: 0;
            padding-right: 0;
            max-width: 100%;
        }

        .content-wrapper .card {
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .report-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .report-table-wrap th,
        .report-table-wrap td {
            white-space: nowrap;
            vertical-align: middle;
        }

        #f_customer {
            max-width: 200px;
        }

        @media (max-width: 767.98px) {
            .content-wrapper .card-header .float-md-right {
                float: none !important;
                width: 100%;
            }

            .content-wrapper .card-header .form-inline {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
            }

            .content-wrapper .card-header .form-inline .form-control,
            .content-wrapper .card-header .form-inline .btn {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
        }
    </style>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        @include('common.msg')
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('order.index') }}">Order</a></li>
                            <li class="breadcrumb-item active">Order Report</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-chart-bar"></i> Order Report</h3>
                                <div class="float-md-right mt-2 mt-md-0">
                                    <form id="reportForm" action="{{ route('order.report') }}" method="get"
                                        class="form-inline">
                                        <select name="customer_id" id="f_customer"
                                            class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0">
                                            <option value="">All Customers</option>
                                            @foreach ($customers as $c)
                                                <option value="{{ $c->id }}"
                                                    {{ (string) $customerId === (string) $c->id ? 'selected' : '' }}>
                                                    {{ $c->name }}{{ $c->phone ? ' (' . $c->phone . ')' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <select name="order_type" class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0">
                                            <option value="">All Types</option>
                                            <option value="1" {{ (string) $orderType === '1' ? 'selected' : '' }}>
                                                Normal Package</option>
                                            <option value="2" {{ (string) $orderType === '2' ? 'selected' : '' }}>
                                                Customize Package</option>
                                        </select>
                                        <select name="payment_status"
                                            class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0">
                                            <option value="">All Payments</option>
                                            <option value="1" {{ (string) $paymentStatus === '1' ? 'selected' : '' }}>
                                                Paid</option>
                                            <option value="0" {{ (string) $paymentStatus === '0' ? 'selected' : '' }}>
                                                Unpaid</option>
                                        </select>
                                        <select name="status" class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0">
                                            <option value="">All Status</option>
                                            <option value="0" {{ (string) $status === '0' ? 'selected' : '' }}>Pending
                                            </option>
                                            <option value="1" {{ (string) $status === '1' ? 'selected' : '' }}>
                                                Confirmed</option>
                                            <option value="2" {{ (string) $status === '2' ? 'selected' : '' }}>
                                                Cancelled</option>
                                        </select>
                                        <input name="from" type="date"
                                            class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0"
                                            value="{{ $from }}" title="From date">
                                        <input name="to" type="date"
                                            class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0"
                                            value="{{ $to }}" title="To date">
                                        <button type="submit"
                                            class="btn btn-sm btn-primary mr-sm-1 mb-1 mb-sm-0">Find</button>
                                        <button type="button" id="btnPrint"
                                            class="btn btn-sm btn-secondary mr-sm-1 mb-1 mb-sm-0">
                                            <i class="fa fa-print"></i> Print
                                        </button>
                                        <button type="button" id="btnPdf" class="btn btn-sm btn-danger mb-1 mb-sm-0">
                                            <i class="fa fa-file-pdf"></i> PDF
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="card-body p-2 p-md-3">
                                <div class="report-table-wrap">
                                    <table class="table table-bordered table-striped table-sm text-nowrap mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Order No</th>
                                                <th>Date</th>
                                                <th>Customer</th>
                                                <th>Phone</th>
                                                <th>Email</th>
                                                <th class="text-right">Subtotal</th>
                                                <th class="text-right">Discount</th>
                                                <th class="text-right">Card Charge</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($rows as $r)
                                                <tr>
                                                    <td>{{ $loop->iteration }}.</td>
                                                    <td>{{ $r->quick_no }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($r->date)->format('d-m-Y') }}</td>
                                                    <td>{{ $r->customer->name ?? 'N/A' }}</td>
                                                    <td>{{ $r->customer->phone ?? 'N/A' }}</td>
                                                    <td>{{ $r->customer->email ?? 'N/A' }}</td>
                                                    <td class="text-right">{{ number_format($r->display_subtotal, 2) }}
                                                    </td>
                                                    <td class="text-right">{{ number_format($r->discount, 2) }}</td>
                                                    <td class="text-right">{{ number_format($r->card_charge, 2) }}</td>
                                                    <td class="text-right">{{ number_format($r->total_amount, 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10">No data found!</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                        @if ($rows->count())
                                            <tfoot>
                                                <tr class="font-weight-bold bg-light">
                                                    <td colspan="6" class="text-right">Total ({{ $rows->count() }}
                                                        orders)</td>
                                                    <td class="text-right">{{ number_format($totals['subtotal'], 2) }}</td>
                                                    <td class="text-right">{{ number_format($totals['discount'], 2) }}</td>
                                                    <td class="text-right">{{ number_format($totals['card_charge'], 2) }}
                                                    </td>
                                                    <td class="text-right">{{ number_format($totals['total'], 2) }}</td>
                                                </tr>
                                            </tfoot>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

{{-- Scripts Section --}}
@section('scripts')
    <script>
        // Form-er current filter diye URL banay
        function exportUrl(base) {
            return base + '?' + $('#reportForm').serialize();
        }

        $('#btnPrint').on('click', function() {
            window.open(exportUrl('{{ route('order.print') }}'), '_blank');
        });

        $('#btnPdf').on('click', function() {
            window.location.href = exportUrl('{{ route('order.pdf') }}');
        });
    </script>
@endsection
