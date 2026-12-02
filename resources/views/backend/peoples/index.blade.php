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
                        <!--                <h1>DataTables</h1>-->
                        @include('common.msg')
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Peoples</li>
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
                        <!-- /.card -->

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"> <i class="fa fa-list"></i> People List </h3>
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
                                @can('people.create')
                                    <div class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary" href="{{ url('/admin/people/create') }}">Create
                                            New</a>
                                    </div>
                                @endcan

                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table class="table table-bordered table-striped table-responsive-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Serial No</th>
                                            <th>Profile Image</th>
                                            <th>Name</th>
                                            <th>Designation</th>
                                            <th>Team</th>
                                            @canany(['people.edit', 'people.delete'])
                                                <th style="width:184px">Action</th>
                                            @else
                                                <th>Status</th>
                                            @endcanany
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $index = 1;
                                        
                                        ?>
                                        @forelse($rows as $r)
                                            <tr>
                                                <td>{{ $index++ }}.</td>
                                                <td>{{ $r->serial_no ?? '' }}</td>
                                                <td><img width="50px" src="{{ $r->profile_photo ?? '' }}"></td>
                                                <td>{{ $r->name ?? '' }}</td>
                                                <td>{{ $r->getDesignation->name ?? '' }}</td>
                                                <td>{{ $r->getTeam->name ?? '' }}</td>
                                                @canany(['people.edit', 'people.delete'])
                                                    <td>
                                                        <form action="/admin/people/{{ $r->id }}" method="POST">
                                                            @csrf
                                                            @method('delete')
                                                            @can('people.edit')
                                                                @if ($r->is_active)
                                                                    <a class="btn btn-sm btn-success"
                                                                        href="/admin/people/{{ $r->id }}?is_active=1">Active</a>
                                                                @else
                                                                    <a class="btn btn-sm btn-warning"
                                                                        href="/admin/people/{{ $r->id }}?is_active=2">Inactive</a>
                                                                @endif
                                                                <a class="btn btn-sm btn-primary"
                                                                    href="/admin/people/{{ $r->id }}/edit"><i
                                                                        class="fa fa-edit "></i></a>
                                                            @endcan
                                                            @can('people.delete')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    onclick="return confirm('Do you want to delete the item?')"><i
                                                                        class="fa fa-trash "></i></button>
                                                            @endcan
                                                        </form>
                                                    </td>
                                                @else
                                                    {{-- edit/delete permission nai: shudhu status dekhabe, click kora jabe na --}}
                                                    <td>
                                                        @if ($r->is_active)
                                                            <span class="badge badge-success">Active</span>
                                                        @else
                                                            <span class="badge badge-warning">Inactive</span>
                                                        @endif
                                                    </td>
                                                @endcanany
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">No data found!</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div>{!! $rows->appends(request()->query())->links('pagination::bootstrap-4') !!}</div>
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

{{-- Styles Section --}}
@section('styles')
    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endsection


{{-- Scripts Section --}}
@section('scripts')
    {{-- vendors --}}
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>

    {{-- page scripts --}}
    <script src="{{ asset('js/pages/crud/datatables/basic/basic.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
@endsection
