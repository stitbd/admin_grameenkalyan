{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')

    {{-- Dashboard 1 --}}
    @parent
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        @include('common.msg')
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Package Assign Report</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-list"></i> Package Assign Report</h3>
                                <div class="pr-2 float-right">
                                    <a class="btn btn-sm btn-primary" href="{{ url('/admin/package-assign') }}">Assign
                                        New</a>
                                </div>
                            </div>

                            {{-- ================= FILTER ================= --}}
                            <div class="card-body border-bottom">
                                <form action="{{ url('/admin/package-assign/report') }}" method="get">
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <label class="mb-1">Package <span class="text-danger">*</span></label>
                                            <select name="package_id" class="form-control" required>
                                                <option value="">Select Package</option>
                                                @foreach ($packages as $p)
                                                    <option value="{{ $p->id }}"
                                                        @if (request('package_id') == $p->id) selected @endif>
                                                        {{ $p->name ?? ($p->title ?? 'Package #' . $p->id) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-8 mb-2">
                                            <label class="mb-1">Health Center Name</label>
                                            <input type="text" name="q" class="form-control"
                                                value="{{ request('q') }}" placeholder="Search health center by name...">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <label class="mb-1">Division</label>
                                            <select name="division_id" id="division_id" class="form-control">
                                                <option value="">All Division</option>
                                                @foreach ($divisions as $division)
                                                    <option value="{{ $division->id }}"
                                                        @if (request('division_id') == $division->id) selected @endif>
                                                        {{ $division->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="mb-1">District</label>
                                            <select name="district_id" id="district_id" class="form-control"
                                                district_id="{{ request('district_id') }}">
                                                <option value="">All District</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="mb-1">Upazilla</label>
                                            <select name="upazilla_id" id="upazilla_id" class="form-control"
                                                upazilla_id="{{ request('upazilla_id') }}">
                                                <option value="">All Upazilla</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i>
                                            Search</button>
                                        <a href="{{ url('/admin/package-assign/report') }}"
                                            class="btn btn-default">Reset</a>
                                    </div>
                                </form>
                            </div>

                            {{-- ================= RESULT ================= --}}
                            <div class="card-body">
                                @if (is_null($rows))
                                    <div class="text-center text-muted py-5">
                                        <i class="fa fa-search fa-2x mb-2"></i><br>
                                        Package select kore <b>Search</b> korun, tahole oi package e assign kora health
                                        center gulo dekhabe.
                                    </div>
                                @else
                                    {{-- single unassign form (bulk form er baire, jate nested form na hoy) --}}
                                    <form id="singleForm" method="POST" style="display:none;">
                                        @csrf
                                        @method('delete')
                                    </form>

                                    {{-- bulk unassign form --}}
                                    <form id="bulkForm" method="POST"
                                        action="{{ url('/admin/package-assign/bulk-unassign') }}">
                                        @csrf
                                        <input type="hidden" name="package_id" value="{{ $package->id }}">

                                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                                            <div>
                                                <b>{{ $package->name ?? ($package->title ?? 'Package #' . $package->id) }}</b>
                                                &mdash; Total assigned health center:
                                                <span class="badge badge-primary">{{ $rows->total() }}</span>
                                            </div>
                                            <div>
                                                <span class="mr-2 text-muted">Selected: <b id="selCount">0</b></span>
                                                <button type="submit" id="bulkBtn" class="btn btn-sm btn-danger"
                                                    disabled>
                                                    <i class="fa fa-trash"></i> Unassign Selected
                                                </button>
                                            </div>
                                        </div>

                                        <table class="table table-bordered table-striped table-responsive-sm">
                                            <thead>
                                                <tr>
                                                    <th style="width:40px">
                                                        <input type="checkbox" id="checkAll"
                                                            title="Select all (this page)">
                                                    </th>
                                                    <th>#</th>
                                                    <th>Image</th>
                                                    <th>Name</th>
                                                    <th>Division</th>
                                                    <th>District</th>
                                                    <th>Upazilla</th>
                                                    <th>Contact</th>
                                                    <th style="width:120px">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($rows as $r)
                                                    <tr>
                                                        <td><input type="checkbox" class="row-check"
                                                                name="healthcenter_ids[]" value="{{ $r->id }}"></td>
                                                        <td>{{ $rows->firstItem() + $loop->index }}.</td>
                                                        <td><img width="80px" src="{{ $r->banner_image ?? '' }}"></td>
                                                        <td>{{ $r->name ?? '' }}</td>
                                                        <td>{{ $r->getDivision->name ?? '' }}</td>
                                                        <td>{{ $r->getDistrict->name ?? '' }}</td>
                                                        <td>{{ $r->getUpazilla->name ?? '' }}</td>
                                                        <td>{{ $r->contact_info ?? '' }}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-danger btn-single"
                                                                data-url="/admin/package-assign/{{ $package->id }}/{{ $r->id }}"
                                                                title="Unassign">
                                                                <i class="fa fa-trash"></i> Unassign
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="9">No data found!</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </form>
                                @endif
                            </div>

                            @if (!is_null($rows))
                                <div>{!! $rows->appends(request()->query())->links('pagination::bootstrap-4') !!}</div>
                            @endif
                        </div>
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
@endsection

{{-- Scripts Section --}}
@section('scripts')
    @parent
    <script>
        // ---------- Bulk / single unassign ----------
        function updateBulk() {
            var total = $('.row-check').length,
                checked = $('.row-check:checked').length;
            $('#selCount').text(checked);
            $('#bulkBtn').prop('disabled', checked === 0);
            $('#checkAll').prop('checked', total > 0 && total === checked);
        }

        $('#checkAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
            updateBulk();
        });
        $(document).on('change', '.row-check', updateBulk);

        $('#bulkForm').on('submit', function(e) {
            var n = $('.row-check:checked').length;
            if (!n || !confirm(n + ' health center(s) will be unassigned from this package. Continue?')) {
                e.preventDefault();
            }
        });

        $('.btn-single').on('click', function() {
            if (confirm('Do you want to unassign this health center?')) {
                $('#singleForm').attr('action', $(this).data('url')).submit();
            }
        });

        updateBulk();

        // ---------- Division > District > Upazilla ----------
        function getDistrictByDivision(district = '') {
            var division_id = $('#division_id').val();
            if (!division_id) {
                $('#district_id').html('<option value="">All District</option>');
                $('#upazilla_id').html('<option value="">All Upazilla</option>');
                return;
            }
            $.ajax({
                url: "/get-district",
                type: "get",
                data: {
                    division: division_id,
                    district: district
                },
                success: function(response) {
                    $('#district_id').html(response);
                    $('#district_id option:first').attr('value', '').text('All District');
                },
                error: function(xhr) {
                    console.log(xhr);
                }
            });
        }

        function getUpazillaByDistrict(upazilla = '', district = '') {
            if (!district) {
                $('#upazilla_id').html('<option value="">All Upazilla</option>');
                return;
            }
            $.ajax({
                url: "/get-upazilla",
                type: "get",
                data: {
                    district: district,
                    upazilla: upazilla
                },
                success: function(response) {
                    $('#upazilla_id').html(response);
                    $('#upazilla_id option:first').attr('value', '').text('All Upazilla');
                },
                error: function(xhr) {
                    console.log(xhr);
                }
            });
        }

        $('#division_id').change(function() {
            $('#upazilla_id').html('<option value="">All Upazilla</option>');
            getDistrictByDivision();
        });

        $('#district_id').change(function() {
            var district_id = $('#district_id').val();
            getUpazillaByDistrict('', /^\d+$/.test(district_id) ? district_id : '');
        });

        // search er por ager select kora division/district/upazilla abar load kore felbo
        $(document).ready(function() {
            var district = $('#district_id').attr('district_id');
            var upazilla = $('#upazilla_id').attr('upazilla_id');
            if ($('#division_id').val()) {
                getDistrictByDivision(district);
                getUpazillaByDistrict(upazilla, district);
            }
        });
    </script>
@endsection
