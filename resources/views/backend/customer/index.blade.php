{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    @parent
    <style>
        /* ===== Page width ===== */
        #customerPage .container-fluid {
            max-width: 100%;
            padding-left: 12px;
            padding-right: 12px;
        }

        /* ===== Table cell style ===== */
        #customerTable th,
        #customerTable td {
            vertical-align: middle;
            font-size: 14px;
        }

        /* ===== DataTables top bar ===== */
        #customerTable_wrapper .row:first-child {
            margin-bottom: 12px;
            align-items: center;
        }

        #customerTable_wrapper .dataTables_length,
        #customerTable_wrapper .dataTables_filter {
            margin: 0;
        }

        #customerTable_wrapper .dataTables_length label,
        #customerTable_wrapper .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            white-space: nowrap;
            font-size: 14px;
        }

        #customerTable_wrapper .dataTables_filter {
            display: flex;
            justify-content: flex-end;
        }

        #customerTable_wrapper .dataTables_filter input {
            width: 240px;
            height: 36px;
            margin: 0;
        }

        #customerTable_wrapper .dataTables_length select {
            width: 80px;
            height: 36px;
            margin: 0;
        }

        /* ===== Bottom bar ===== */
        #customerTable_wrapper .row:last-child {
            margin-top: 12px;
            align-items: center;
        }

        #customerTable_wrapper .dataTables_info {
            padding-top: 0;
            font-size: 14px;
        }

        #customerTable_wrapper .dataTables_paginate {
            display: flex;
            justify-content: flex-end;
        }

        #customerTable_wrapper .dataTables_paginate .pagination {
            margin: 0;
        }

        /* ===== Modal image preview ===== */
        #imagePreview {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 1px solid #ddd;
        }
    </style>

    <div class="content-wrapper" id="customerPage">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        @include('common.msg')
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Customer</li>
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
                                <h3 class="card-title"><i class="fa fa-list"></i> Customer List</h3>
                                <button type="button" class="btn btn-primary btn-sm float-right" id="btnAddCustomer">
                                    <i class="fa fa-plus"></i> Add Customer
                                </button>
                            </div>
                            <div class="card-body">
                                <div style="width:100%; overflow-x:auto;">
                                    <table id="customerTable" class="table table-bordered table-striped w-100">
                                        <thead>
                                            <tr>
                                                <th style="width:50px">#</th>
                                                <th style="width:70px">Image</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Email</th>
                                                <th style="width:90px">Status</th>
                                                <th>Card No</th>
                                                <th>Issued</th>
                                                <th>Expires</th>
                                                <th style="width:100px">Card Status</th>
                                                <th style="width:130px">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Create / Edit Modal --}}
        <div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form id="customerForm" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title" id="customerModalTitle">Add Customer</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            {{-- Error box --}}
                            <div class="alert alert-danger d-none" id="errorBox"></div>

                            {{-- Edit korle ekhane id thakbe, create e faka --}}
                            <input type="hidden" id="customer_id" value="">

                            <div class="form-group">
                                <label>Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" id="email" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Password <span class="text-danger" id="passwordStar">*</span></label>
                                <input type="password" name="password" id="password" class="form-control">
                                <small class="text-muted d-none" id="passwordHelp">Leave blank to keep the old
                                    password</small>
                            </div>

                            <div class="form-group">
                                <label>Image</label><br>
                                <img src="{{ asset('default-user.png') }}" id="imagePreview" class="mb-2">
                                <input type="file" name="image" id="image" class="form-control-file"
                                    accept="image/png, image/jpeg">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="btnSave">Save</button>
                        </div>
                    </form>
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
        $(document).ready(function() {

            var defaultImage = '{{ asset('default-user.png') }}';

            var table = $('#customerTable').DataTable({
                processing: true,
                serverSide: true,
                autoWidth: false,
                order: [],
                pageLength: 25,
                lengthMenu: [10, 25, 50, 100],
                dom: "<'row'<'col-sm-6'l><'col-sm-6'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                ajax: '{{ route('customer.getdata') }}',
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
                        data: 'image_show',
                        name: 'image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    {
                        data: 'email_show',
                        name: 'email'
                    },
                    {
                        data: 'status_show',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'card_no_show',
                        name: 'card_no_show',
                        orderable: false
                    },
                    {
                        data: 'issued_show',
                        name: 'issued_show',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'expires_show',
                        name: 'expires_show',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'card_status',
                        name: 'card_status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // ---------- Modal helper ----------
            function resetForm() {
                $('#customerForm')[0].reset();
                $('#customer_id').val('');
                $('#errorBox').addClass('d-none').html('');
                $('#imagePreview').attr('src', defaultImage);
            }

            // ---------- Add button ----------
            $('#btnAddCustomer').on('click', function() {
                resetForm();
                $('#customerModalTitle').text('Add Customer');
                $('#passwordStar').removeClass('d-none');
                $('#passwordHelp').addClass('d-none');
                $('#customerModal').modal('show');
            });

            // ---------- Edit button ----------
            $(document).on('click', '.btn-edit-customer', function() {
                var id = $(this).data('id');
                var url = '{{ route('customer.edit', ':id') }}'.replace(':id', id);

                resetForm();

                $.get(url, function(data) {
                    $('#customer_id').val(data.id);
                    $('#name').val(data.name);
                    $('#phone').val(data.phone);
                    $('#email').val(data.email);
                    $('#imagePreview').attr('src', data.image_url);

                    $('#customerModalTitle').text('Edit Customer');
                    $('#passwordStar').addClass('d-none');
                    $('#passwordHelp').removeClass('d-none');
                    $('#customerModal').modal('show');
                }).fail(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Could not load customer data!'
                    });
                });
            });

            // ---------- Image preview ----------
            $('#image').on('change', function() {
                var file = this.files[0];
                if (file) {
                    $('#imagePreview').attr('src', URL.createObjectURL(file));
                }
            });

            // ---------- Save (create + update) ----------
            $('#customerForm').on('submit', function(e) {
                e.preventDefault();

                var id = $('#customer_id').val();
                var formData = new FormData(this);
                formData.append('_token', '{{ csrf_token() }}');

                var url = '{{ route('customer.store') }}';

                // id thakle update
                if (id) {
                    url = '{{ route('customer.update', ':id') }}'.replace(':id', id);
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#btnSave').prop('disabled', true);
                        $('#errorBox').addClass('d-none').html('');
                    },
                    success: function(response) {
                        $('#btnSave').prop('disabled', false);
                        $('#customerModal').modal('hide');
                        table.ajax.reload(null, false); // same page-e thakbe

                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    },
                    error: function(xhr) {
                        $('#btnSave').prop('disabled', false);

                        var html = '';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(i, msg) {
                                html += '<div>' + msg + '</div>';
                            });
                        } else {
                            html = 'Something went wrong!';
                        }
                        $('#errorBox').html(html).removeClass('d-none');
                    }
                });
            });

            // ---------- Customer status change ----------
            $(document).on('click', '.btn-toggle-status', function() {
                var btn = $(this);
                var id = btn.data('id');
                var status = btn.data('status');
                var url = '{{ route('customer.toggleStatus', ':id') }}'.replace(':id', id);

                var text = status == 1 ? 'Make this customer Inactive?' : 'Make this customer Active?';

                Swal.fire({
                    title: 'Are you sure?',
                    text: text,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, change it!'
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        beforeSend: function() {
                            btn.prop('disabled', true);
                        },
                        success: function(response) {
                            table.ajax.reload(null, false); // same page-e thakbe
                            Swal.fire({
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                        },
                        error: function(xhr) {
                            btn.prop('disabled', false);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong!'
                            });
                        }
                    });
                });
            });

            // ---------- Delete ----------
            $(document).on('click', '.btn-delete-customer', function() {
                var btn = $(this);
                var id = btn.data('id');
                var url = '{{ route('customer.destroy', ':id') }}'.replace(':id', id);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'DELETE'
                        },
                        beforeSend: function() {
                            btn.prop('disabled', true);
                        },
                        success: function(response) {
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                        },
                        error: function(xhr) {
                            btn.prop('disabled', false);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: (xhr.responseJSON && xhr.responseJSON
                                        .message) ||
                                    'Something went wrong!'
                            });
                        }
                    });
                });
            });
        });
    </script>
@endsection
