{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    @parent
    <style>
        /* ===== Boro screen gap fix: bhitorer container full width ===== */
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

        /* Layout-er onno common wrapper (jodi thake) */
        .page-body,
        .page-content,
        .main-content,
        .main-panel,
        #page-content {
            max-width: 100% !important;
        }

        /* ===== Responsive table ===== */
        .order-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        #orderTable th,
        #orderTable td {
            white-space: nowrap;
            vertical-align: middle;
        }

        /* ===== DataTables controls ===== */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_info {
            display: flex;
            align-items: center;
            margin: 8px 0;
        }

        .dataTables_wrapper .dataTables_length label {
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            white-space: nowrap;
        }

        .dataTables_wrapper .dataTables_length select {
            width: auto;
            display: inline-block;
        }

        .dataTables_wrapper .dataTables_paginate {
            margin: 8px 0;
            float: right;
        }

        .dataTables_wrapper .dataTables_paginate .pagination {
            margin: 0;
            flex-wrap: wrap;
        }

        /* ===== Mobile ===== */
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
            .content-wrapper .card-header .form-inline .input-group {
                width: 100% !important;
                margin: 0 !important;
            }

            .dataTables_wrapper .dataTables_paginate {
                float: none;
                display: flex;
                justify-content: center;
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
                            <li class="breadcrumb-item active">Order</li>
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
                                <h3 class="card-title"><i class="fa fa-list"></i> Order List</h3>
                                <div class="float-md-right mt-2 mt-md-0">
                                    <div class="form-inline">
                                        <select id="f_type" class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0">
                                            <option value="">All Types</option>
                                            <option value="1">Normal Package</option>
                                            <option value="2">Customize Package</option>
                                        </select>
                                        <select id="f_payment" class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0">
                                            <option value="">All Payments</option>
                                            <option value="1">Paid</option>
                                            <option value="0">Unpaid</option>
                                        </select>
                                        <select id="f_status" class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0">
                                            <option value="">All Status</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Confirm</option>
                                            <option value="2">Cancelled</option>
                                        </select>
                                        <input id="f_from" type="date"
                                            class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0"
                                            value="{{ $from }}" title="From date">
                                        <input id="f_to" type="date"
                                            class="form-control form-control-sm mr-sm-1 mb-1 mb-sm-0"
                                            value="{{ $to }}" title="To date">
                                        <div class="input-group">
                                            <input id="f_q" type="text"
                                                class="form-control form-control-sm search_field" placeholder="Search...">
                                            <button onclick="emptySearchField()" type="button" class="btn bg-transparent"
                                                style="margin-left: -40px; z-index: 100;">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <div class="input-group-append">
                                                <button id="btnFind" class="btn btn-sm btn-primary"
                                                    type="button">Find</button>
                                            </div>
                                        </div>
                                        <div class="input-group-append">
                                            <button id="btnPrint" class="btn btn-sm btn-secondary" type="button">
                                                <i class="fa fa-print"></i> Print
                                            </button>
                                            <button id="btnPdf" class="btn btn-sm btn-danger" type="button">
                                                <i class="fa fa-file-pdf"></i> PDF
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-2 p-md-3">
                                <div class="order-table-wrap">
                                    <table id="orderTable"
                                        class="table table-bordered table-striped table-sm text-nowrap mb-0 w-100">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Order No</th>
                                                <th>Type</th>
                                                <th>Date</th>
                                                <th>Customer</th>
                                                <th>Phone</th>
                                                <th>Email</th>
                                                <th class="text-right">Subtotal</th>
                                                <th class="text-right">Discount</th>
                                                <th class="text-right">Card Charge</th>
                                                <th class="text-right">Total</th>
                                                <th>Payment</th>
                                                <th>Status</th>
                                                <th style="width:110px">Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr class="font-weight-bold bg-light">
                                                <th colspan="7" class="text-right">Total</th>
                                                <th class="text-right" id="t_subtotal"></th>
                                                <th class="text-right" id="t_discount"></th>
                                                <th class="text-right" id="t_card"></th>
                                                <th class="text-right" id="t_total"></th>
                                                <th colspan="3"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="modal fade" id="orderModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-file-invoice"></i> Invoice</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="orderModalBody">
                    <div class="text-center p-5">Loading...</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="btnPrintInvoice">
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-edit"></i> Update Status</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="us_order_id">

                    <div class="form-group">
                        <label>Payment</label>
                        <select id="us_payment" class="form-control">
                            <option value="0">Unpaid</option>
                            <option value="1">Paid</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select id="us_status" class="form-control">
                            <option value="0">Pending</option>
                            <option value="1">Confirmed</option>
                            <option value="2">Cancelled</option>
                        </select </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="btnSaveStatus">Save</button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    {{-- Scripts Section --}}
    @section('scripts')
        {{-- Layout-e DataTables age thekei load thakle ei 2 line bad din --}}
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

        <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
        <script>
            // 4210 / "4,210.00" duitai -> "4,210.00"
            function money(v) {
                var n = parseFloat(String(v).replace(/,/g, ''));
                if (isNaN(n)) return v;
                return n.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // 2026-11-26 -> 26-11-2026
            function dmy(v) {
                if (!v) return '-';
                var m = /^(\d{4})-(\d{2})-(\d{2})/.exec(v);
                return m ? m[3] + '-' + m[2] + '-' + m[1] : v;
            }

            $(document).ready(function() {
                var table = $('#orderTable').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    autoWidth: false,
                    order: [],
                    pageLength: 25,
                    lengthMenu: [10, 25, 50, 100],
                    dom: "<'row'<'col-12 col-md-6'l>>" +
                        "<'row'<'col-12'tr>>" +
                        "<'row'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
                    ajax: {
                        url: '{{ route('order.getdata') }}',
                        data: function(d) {
                            d.order_type = $('#f_type').val();
                            d.payment_status = $('#f_payment').val();
                            d.status = $('#f_status').val();
                            d.from = $('#f_from').val();
                            d.to = $('#f_to').val();
                            d.q = $('#f_q').val();
                        }
                    },
                    columns: [{
                            data: null,
                            name: 'serial_number',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                return (meta.row + meta.settings._iDisplayStart + 1) + '.';
                            }
                        },
                        {
                            data: 'quick_no',
                            name: 'quick_no'
                        },
                        {
                            data: 'type',
                            name: 'type',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'date',
                            name: 'date',
                            render: function(d) {
                                return dmy(d);
                            }
                        },
                        {
                            data: 'customer_name',
                            name: 'customer_name',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'customer_phone',
                            name: 'customer_phone',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'customer_email',
                            name: 'customer_email',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'display_subtotal',
                            name: 'display_subtotal',
                            orderable: false,
                            searchable: false,
                            className: 'text-right',
                            render: function(d) {
                                return money(d);
                            }
                        },
                        {
                            data: 'discount',
                            name: 'discount',
                            className: 'text-right',
                            render: function(d) {
                                return money(d);
                            }
                        },
                        {
                            data: 'card_charge',
                            name: 'card_charge',
                            className: 'text-right',
                            render: function(d) {
                                return money(d);
                            }
                        },
                        {
                            data: 'total_amount',
                            name: 'total_amount',
                            className: 'text-right',
                            render: function(d) {
                                return money(d);
                            }
                        },
                        {
                            data: 'payment',
                            name: 'payment',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'status_badge',
                            name: 'status_badge',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function() {
                        var json = this.api().ajax.json();
                        var t = json && json.totals;
                        if (!t) return;
                        $('#t_subtotal').text(money(t.subtotal));
                        $('#t_discount').text(money(t.discount));
                        $('#t_card').text(money(t.card_charge));
                        $('#t_total').text(money(t.total));
                    }
                });

                $('#btnFind').on('click', function() {
                    table.ajax.reload();
                });
                $('#f_q').on('keyup', function(e) {
                    if (e.key === 'Enter') table.ajax.reload();
                });
                $('#f_type, #f_payment, #f_status, #f_from, #f_to').on('change', function() {
                    table.ajax.reload();
                });

                window.emptySearchField = function() {
                    $('#f_q').val('');
                    table.ajax.reload();
                };
            });
            $(document).on('click', '.btn-update-status', function() {
                $('#us_order_id').val($(this).data('id'));
                $('#us_payment').val($(this).data('payment'));
                $('#us_status').val($(this).data('status'));
                $('#statusModal').modal('show');
            });

            // Save button click -> server-e pathao
            $('#btnSaveStatus').on('click', function() {
                var btn = $(this);
                var id = $('#us_order_id').val();
                var url = '{{ route('order.updateStatus', ':id') }}'.replace(':id', id);

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        payment_status: $('#us_payment').val(),
                        status: $('#us_status').val()
                    },
                    beforeSend: function() {
                        btn.prop('disabled', true); // double click thekate
                    },
                    success: function(response) {
                        $('#statusModal').modal('hide');
                        $('#orderTable').DataTable().ajax.reload(null, false); // same page-e thakbe

                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    },
                    error: function(xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!';

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: msg
                        });
                    },
                    complete: function() {
                        btn.prop('disabled', false);
                    }
                });
            });
            $(document).on('click', '.btn-view-order', function() {
                var url = $(this).data('url');
                $('#orderModalBody').html('<div class="text-center p-5">Loading...</div>');
                $('#orderModal').modal('show');

                $.get(url)
                    .done(function(html) {
                        $('#orderModalBody').html(html);
                    })
                    .fail(function() {
                        $('#orderModalBody').html(
                            '<div class="text-center text-danger p-5">Failed to load invoice!</div>');
                    });
            });

            $('#btnPrintInvoice').on('click', function() {
                var content = document.getElementById('orderModalBody').innerHTML;
                var w = window.open('', '_blank', 'width=900,height=700');
                w.document.write('<html><head><title>Invoice</title></head><body>' + content + '</body></html>');
                w.document.close();
                w.focus();
                setTimeout(function() {
                    w.print();
                    w.close();
                }, 300);
            });

            function exportUrl(base) {
                var params = $.param({
                    order_type: $('#f_type').val(),
                    payment_status: $('#f_payment').val(),
                    status: $('#f_status').val(),
                    from: $('#f_from').val(),
                    to: $('#f_to').val(),
                    q: $('#f_q').val()
                });
                return base + '?' + params;
            }

            $('#btnPrint').on('click', function() {
                window.open(exportUrl('{{ route('order.print') }}'), '_blank');
            });

            $('#btnPdf').on('click', function() {
                window.location.href = exportUrl('{{ route('order.pdf') }}');
            });
        </script>
    @endsection
