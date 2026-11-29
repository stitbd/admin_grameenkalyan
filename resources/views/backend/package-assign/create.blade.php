{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    @parent

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        .pa-step {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
        }

        .pa-step .num {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #3699ff;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 12px;
        }

        .pa-step h5 {
            margin: 0;
            font-weight: 600;
        }

        .pa-step small {
            display: block;
            color: #7e8299;
        }

        .pa-section {
            background: #fff;
            border: 1px solid #ebedf3;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
        }

        /* package cards */
        .pkg-card {
            display: block;
            cursor: pointer;
            margin: 0;
            height: 100%;
        }

        .pkg-card input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .pkg-inner {
            border: 2px solid #e4e6ef;
            border-radius: 12px;
            padding: 16px 18px;
            height: 100%;
            display: flex;
            align-items: center;
            transition: all .15s ease;
            background: #fff;
        }

        .pkg-card:hover .pkg-inner {
            border-color: #a6d1ff;
            box-shadow: 0 4px 14px rgba(54, 153, 255, .12);
        }

        .pkg-card input:checked+.pkg-inner {
            border-color: #3699ff;
            background: #f1f8ff;
            box-shadow: 0 4px 14px rgba(54, 153, 255, .18);
        }

        .pkg-radio {
            width: 22px;
            height: 22px;
            border: 2px solid #b5b5c3;
            border-radius: 50%;
            margin-right: 14px;
            flex-shrink: 0;
            position: relative;
            transition: all .15s;
        }

        .pkg-card input:checked+.pkg-inner .pkg-radio {
            border-color: #3699ff;
            background: #3699ff;
        }

        .pkg-card input:checked+.pkg-inner .pkg-radio::after {
            content: '';
            position: absolute;
            top: 4px;
            left: 4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #fff;
        }

        .pkg-name {
            font-weight: 600;
            color: #3f4254;
        }

        /* filters / toolbar */
        .pa-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            background: #f3f6f9;
            border-radius: 10px;
            padding: 10px 16px;
            margin: 14px 0 12px;
        }

        .pa-toolbar .stat {
            color: #5e6278;
            margin-right: 18px;
        }

        .pa-toolbar .stat b {
            color: #181c32;
        }

        /* health center items */
        #hcList {
            max-height: 440px;
            overflow-y: auto;
            padding: 4px;
        }

        .hc-item {
            display: block;
            cursor: pointer;
            margin: 0;
        }

        .hc-item input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .hc-inner {
            display: flex;
            align-items: flex-start;
            border: 1px solid #ebedf3;
            border-radius: 10px;
            padding: 10px 14px;
            transition: all .12s ease;
            background: #fff;
        }

        .hc-item:hover .hc-inner {
            border-color: #a6d1ff;
            background: #fafcff;
        }

        .hc-box {
            width: 20px;
            height: 20px;
            border: 2px solid #b5b5c3;
            border-radius: 5px;
            margin: 2px 12px 0 0;
            flex-shrink: 0;
            position: relative;
            transition: all .12s;
        }

        .hc-item input:checked+.hc-inner {
            border-color: #3699ff;
            background: #f1f8ff;
        }

        .hc-item input:checked+.hc-inner .hc-box {
            background: #3699ff;
            border-color: #3699ff;
        }

        .hc-item input:checked+.hc-inner .hc-box::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 1px;
            width: 5px;
            height: 10px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .hc-item input:disabled+.hc-inner {
            background: #f5f5f5;
            opacity: .65;
            cursor: not-allowed;
        }

        .hc-item input:disabled+.hc-inner .hc-box {
            background: #e4e6ef;
            border-color: #e4e6ef;
        }

        .hc-name {
            font-weight: 500;
            color: #3f4254;
            line-height: 1.3;
        }

        .hc-addr {
            font-size: 12px;
            color: #a1a5b7;
        }

        .hc-badge {
            display: none;
            font-size: 11px;
            background: #e8fff3;
            color: #1bc5bd;
            border-radius: 4px;
            padding: 1px 7px;
            margin-left: 6px;
        }

        /* select2 polish */
        .select2-container--default .select2-selection--multiple {
            border: 1px solid #e4e6ef;
            border-radius: 6px;
            min-height: 40px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background: #e1f0ff;
            border: 0;
            color: #3699ff;
        }

        /* sticky action bar */
        .pa-action {
            position: sticky;
            bottom: 0;
            z-index: 5;
            background: #fff;
            border-top: 1px solid #ebedf3;
            padding: 14px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 -4px 14px rgba(0, 0, 0, .04);
        }

        .pa-summary {
            color: #5e6278;
        }

        .pa-summary b {
            color: #3699ff;
        }
    </style>

    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-plus"></i> Package Assign to Health Center</h3>
                            </div>

                            <form id="assignForm" method="POST" action="{{ url('/admin/package-assign') }}">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                <div class="card-body" style="background:#f9fafc;">

                                    @if (session('success'))
                                        <div class="alert alert-success">{{ session('success') }}</div>
                                    @endif
                                    @if (session('error'))
                                        <div class="alert alert-danger">{{ session('error') }}</div>
                                    @endif
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            @foreach ($errors->all() as $error)
                                                <div>{{ $error }}</div>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- ============ STEP 1: PACKAGE ============ --}}
                                    <div class="pa-section">
                                        <div class="pa-step">
                                            <div class="num">1</div>
                                            <div>
                                                <h5>Select Package</h5>
                                                <small>Ekta package select korun</small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            @foreach ($packages as $package)
                                                <div class="col-lg-4 col-md-6 mb-3">
                                                    <label class="pkg-card">
                                                        <input type="radio" name="package_id" value="{{ $package->id }}"
                                                            data-name="{{ $package->name ?? ($package->title ?? 'Package #' . $package->id) }}"
                                                            @if (old('package_id') == $package->id) checked @endif>
                                                        <div class="pkg-inner">
                                                            <span class="pkg-radio"></span>
                                                            <span
                                                                class="pkg-name">{{ $package->name ?? ($package->title ?? 'Package #' . $package->id) }}</span>
                                                        </div>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- ============ STEP 2: HEALTH CENTER ============ --}}
                                    <div class="pa-section mb-0">
                                        <div class="pa-step">
                                            <div class="num">2</div>
                                            <div>
                                                <h5>Select Health Center(s)</h5>
                                                <small>Filter ba search kore health center select korun</small>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <select id="f_division" class="form-control">
                                                    <option value="">All Division</option>
                                                    @foreach ($divisions as $division)
                                                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <select id="f_district" class="form-control">
                                                    <option value="">All District</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <select id="f_upazilla" class="form-control">
                                                    <option value="">All Upazilla</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mt-2">
                                            <select id="hc_search" multiple="multiple" style="width:100%">
                                                @foreach ($healthCenters as $hc)
                                                    <option value="{{ $hc->id }}">{{ $hc->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="pa-toolbar">
                                            <label class="mb-0" style="cursor:pointer;">
                                                <input type="checkbox" id="hc_all"> <span class="ml-1">Select All
                                                    (shown)</span>
                                            </label>
                                            <div>
                                                <span class="stat">Showing: <b id="hcShown">0</b></span>
                                                <span class="stat">Selected: <b id="hcSelected"
                                                        class="text-primary">0</b></span>
                                                <button type="button" id="hcClear"
                                                    class="btn btn-sm btn-outline-danger">Clear</button>
                                            </div>
                                        </div>

                                        <div id="hcList">
                                            <div class="row">
                                                @foreach ($healthCenters as $hc)
                                                    <div class="col-lg-6 hc-row mb-2" data-id="{{ $hc->id }}"
                                                        data-division="{{ $hc->division_id }}"
                                                        data-district="{{ $hc->district_id }}"
                                                        data-upazilla="{{ $hc->upazilla_id }}">
                                                        <label class="hc-item">
                                                            <input type="checkbox" class="hc-check"
                                                                name="healthcenter_ids[]" value="{{ $hc->id }}"
                                                                @if (in_array($hc->id, old('healthcenter_ids', []))) checked @endif>
                                                            <div class="hc-inner">
                                                                <span class="hc-box"></span>
                                                                <div>
                                                                    <div class="hc-name">{{ $hc->name }}<span
                                                                            class="hc-badge">Assigned</span></div>
                                                                    <div class="hc-addr">{{ $hc->address }}</div>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div id="hcEmpty" class="text-center text-muted py-5" style="display:none;">
                                                <i class="fa fa-search fa-2x mb-2"></i><br>No health center found
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- sticky action bar --}}
                                <div class="pa-action">
                                    <div class="pa-summary" id="summary">Package select korun</div>
                                    <div>
                                        <a href="{{ url('/admin/package-assign') }}" class="btn btn-light mr-2">Reset</a>
                                        <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>
                                            <i class="fa fa-check"></i> Assign
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('scripts')
    @parent
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(function() {

            var assignedMap = @json($assigned); // { package_id: [healthcenter ids] }

            $('#hc_search').select2({
                placeholder: 'Search health center by name...',
                allowClear: true
            });

            function num(v) {
                return /^\d+$/.test(v || '') ? v : '';
            }

            // ---------- Package ----------
            function applyAssigned() {
                var pkg = $('input[name=package_id]:checked').val();
                var assigned = (pkg && assignedMap[pkg]) ? assignedMap[pkg].map(String) : [];

                $('.hc-row').each(function() {
                    var $r = $(this),
                        isAssigned = assigned.indexOf(String($r.data('id'))) !== -1;
                    var $cb = $r.find('.hc-check');
                    if (isAssigned) $cb.prop('checked', false);
                    $cb.prop('disabled', isAssigned);
                    $r.find('.hc-badge').toggle(isAssigned);
                });
                updateState();
            }
            $('input[name=package_id]').on('change', applyAssigned);

            // ---------- Filters ----------
            function applyFilters() {
                var div = num($('#f_division').val()),
                    dis = num($('#f_district').val()),
                    upa = num($('#f_upazilla').val()),
                    picked = ($('#hc_search').val() || []).map(String);

                var shown = 0;
                $('.hc-row').each(function() {
                    var $r = $(this),
                        show = true;
                    if (div && String($r.data('division')) !== div) show = false;
                    if (dis && String($r.data('district')) !== dis) show = false;
                    if (upa && String($r.data('upazilla')) !== upa) show = false;
                    if (picked.length && picked.indexOf(String($r.data('id'))) === -1) show = false;
                    $r.toggle(show);
                    if (show) shown++;
                });
                $('#hcShown').text(shown);
                $('#hcEmpty').toggle(shown === 0);
                updateState();
            }

            function updateState() {
                var $eligible = $('.hc-row:visible .hc-check:not(:disabled)');
                var checked = $('.hc-check:checked').length;
                var $pkg = $('input[name=package_id]:checked');

                $('#hcSelected').text(checked);
                $('#hc_all').prop('checked', $eligible.length > 0 && $eligible.length === $eligible.filter(
                    ':checked').length);

                if (!$pkg.length) {
                    $('#summary').text('Package select korun');
                } else if (!checked) {
                    $('#summary').html('Package: <b>' + $pkg.data('name') + '</b> — health center select korun');
                } else {
                    $('#summary').html('<b>' + $pkg.data('name') + '</b> → <b>' + checked + '</b> health center');
                }
                $('#submitBtn').prop('disabled', !($pkg.length && checked));
            }

            $('#hc_all').on('change', function() {
                $('.hc-row:visible .hc-check:not(:disabled)').prop('checked', this.checked);
                updateState();
            });
            $('.hc-check').on('change', updateState);
            $('#hcClear').on('click', function() {
                $('.hc-check').prop('checked', false);
                updateState();
            });
            $('#hc_search').on('change', applyFilters);

            // ---------- Division > District > Upazilla ----------
            $('#f_division').on('change', function() {
                var division = num($(this).val());
                $('#f_district').html('<option value="">All District</option>');
                $('#f_upazilla').html('<option value="">All Upazilla</option>');
                if (division) {
                    $.get('/get-district', {
                        division: division,
                        district: ''
                    }, function(res) {
                        $('#f_district').html(res);
                        $('#f_district option:first').attr('value', '').text('All District');
                    });
                }
                applyFilters();
            });

            $('#f_district').on('change', function() {
                var district = num($(this).val());
                $('#f_upazilla').html('<option value="">All Upazilla</option>');
                if (district) {
                    $.get('/get-upazilla', {
                        district: district,
                        upazilla: ''
                    }, function(res) {
                        $('#f_upazilla').html(res);
                        $('#f_upazilla option:first').attr('value', '').text('All Upazilla');
                    });
                }
                applyFilters();
            });
            $('#f_upazilla').on('change', applyFilters);

            // ---------- Submit ----------
            $('#assignForm').on('submit', function(e) {
                var $pkg = $('input[name=package_id]:checked'),
                    h = $('.hc-check:checked').length;
                if (!$pkg.length || !h) {
                    e.preventDefault();
                    return;
                }
                if (!confirm('"' + $pkg.data('name') + '" will be assigned to ' + h +
                        ' health center(s). Continue?')) {
                    e.preventDefault();
                }
            });

            applyAssigned();
            applyFilters();
        });
    </script>
@endsection
