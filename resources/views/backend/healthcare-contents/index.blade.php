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
                            <li class="breadcrumb-item active">Healthcare Contents</li>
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
                                <h3 class="card-title"> <i class="fa fa-list"></i> Healthcare Content List </h3>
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
                                {{-- @can('healthcare-contents.create')
                                    <div class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ url('/admin/healthcare-contents/create') }}">Create New</a>
                                    </div>
                                @endcan --}}
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table class="table table-bordered table-striped table-responsive">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Banner Image</th>
                                            <th>Banner Title</th>
                                            <th>Banner Subtitle</th>
                                            <th>Service Heading</th>
                                            <th>Service Title One</th>
                                            <th>Service Title Two</th>
                                            <th>Medical Care Heading</th>
                                            <th>Medical Care Title One</th>
                                            <th>Medical Care Title Two</th>
                                            <th>Medical Care Description</th>
                                            <th style="width:184px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $index = 1; ?>
                                        @forelse($rows as $r)
                                            <tr>
                                                <td>{{ $index++ }}.</td>
                                                <td>
                                                    @if ($r->banner_image ?? '')
                                                        <img width="50px" src="{{ $r->banner_image }}">
                                                    @endif
                                                </td>
                                                <td>{{ $r->banner_title ?? '' }}</td>
                                                <td>{{ $r->banner_subtitle ?? '' }}</td>
                                                <td>{{ $r->service_heading ?? '' }}</td>
                                                <td>{{ $r->service_title_one ?? '' }}</td>
                                                <td>{{ $r->service_title_two ?? '' }}</td>
                                                <td>{{ $r->medical_care_heading ?? '' }}</td>
                                                <td>{{ $r->medical_care_title_one ?? '' }}</td>
                                                <td>{{ $r->medical_care_title_two ?? '' }}</td>
                                                <td>{!! wordSummary($r->medical_care_description ?? '', 100) !!}</td>
                                                <td>
                                                    <form action="/admin/healthcare-contents/{{ $r->id }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('delete')
                                                        @can('healthcare-contents.edit')
                                                            <a class="btn btn-sm btn-primary"
                                                                href="/admin/healthcare-contents/{{ $r->id }}/edit"><i
                                                                    class="fa fa-edit "></i></a>
                                                        @endcan
                                                        {{-- @can('healthcare-contents.delete')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Do you want to delete the item?')"><i
                                                                    class="fa fa-trash "></i></button>
                                                        @endcan --}}
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12" class="text-center font-weight-bold text-primary">No data
                                                    found!</td>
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
