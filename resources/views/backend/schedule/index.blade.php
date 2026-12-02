{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    @parent
    @php
        // Action column dekhabo kina (edit ba delete, jekono ekta thakle)
        $showAction = auth()->user()->can('schedule.edit') || auth()->user()->can('schedule.delete');
    @endphp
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
                            <li class="breadcrumb-item active">Schedule</li>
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
                                <h3 class="card-title"><i class="fa fa-list"></i> Schedule List</h3>
                                <div class="float-right">
                                    <form action="" method="get">
                                        <div class="input-group">
                                            <input name="q" type="text" class="form-control search_field"
                                                value="{{ request()->input('q') ?? '' }}" placeholder="Search...">
                                            <button onclick="emptySearchField()" type="button" class="btn bg-transparent"
                                                style="margin-left: -40px; z-index: 100;">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <div class="input-group-append">
                                                <button class="btn btn-sm btn-primary" type="submit">Find</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                @can('schedule.create')
                                    <div class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary" href="{{ url('/admin/schedule/create') }}">Create
                                            New</a>
                                    </div>
                                @endcan
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered table-striped table-responsive-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Tab Label</th>
                                            <th>Title</th>
                                            <th>Days</th>
                                            <th>Time</th>
                                            @if ($showAction)
                                                <th style="width:184px">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($rows as $r)
                                            <tr>
                                                <td>{{ $rows->firstItem() + $loop->index }}.</td>
                                                <td>{{ $r->tabLabel ?? '' }}</td>
                                                <td>{{ $r->title ?? '' }}</td>
                                                <td>{{ $r->days ?? '' }}</td>
                                                <td>{{ $r->time ?? '' }}</td>
                                                @if ($showAction)
                                                    <td>
                                                        <form action="/admin/schedule/{{ $r->id }}" method="POST"
                                                            onsubmit="return confirm('Do you want to delete the item?')">
                                                            @csrf
                                                            @method('delete')
                                                            @can('schedule.edit')
                                                                <a class="btn btn-sm btn-primary"
                                                                    href="/admin/schedule/{{ $r->id }}/edit"><i
                                                                        class="fa fa-edit"></i></a>
                                                            @endcan
                                                            @can('schedule.delete')
                                                                <button type="submit" class="btn btn-sm btn-danger"><i
                                                                        class="fa fa-trash"></i></button>
                                                            @endcan
                                                        </form>
                                                    </td>
                                                @endif
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ $showAction ? 6 : 5 }}">No data found!</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div>{!! $rows->appends(request()->query())->links('pagination::bootstrap-4') !!}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
{{-- Scripts Section --}}
@section('scripts')
    <script src="{{ asset('js/pages/crud/datatables/basic/basic.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
@endsection
