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
                            <li class="breadcrumb-item active">Home Contents</li>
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
                                <h3 class="card-title"> <i class="fa fa-list"></i> Home Content List </h3>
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
                                {{-- <div class="pr-2 float-right">
                                    <a class="btn btn-sm btn-primary" href="{{ url('/admin/home-contents/create') }}">Create
                                        New</a>
                                </div> --}}

                            </div>
                            <!-- /.card-header -->
                            <div class="card-body table-responsive">
                                <table class="table table-bordered table-striped table-responsive-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Logo</th>
                                            <th>Badge Image</th>
                                            <th>Intro Title</th>
                                            <th>Intro Sub Titles</th>
                                            <th>Chairman Thumb Image</th>
                                            <th>Chairman Speech</th>
                                            <th>Chairman Details</th>
                                            <th>MD Thumb Image</th>
                                            <th>MD Speech</th>
                                            <th>MD Details</th>
                                            <th>AR Banner Image</th>
                                            <th>MHI Banner Image</th>
                                            <th>Annually Serve</th>
                                            <th>Work Together Title</th>
                                            <th>Work Together Description</th>
                                            <th>Work Together Image</th>
                                            <th style="width:184px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $index = 1;
                                        
                                        ?>
                                        @forelse($rows as $r)
                                            <tr>
                                                <td>{{ $index++ }}.</td>
                                                <td><img width="100px" src="{{ $r->navbar_logo ?? '' }}"></td>
                                                <td><img width="50px" src="{{ $r->badge_image ?? '' }}"></td>
                                                <td>{{ $r->intro_title ?? '' }}</td>
                                                <td>
                                                    {{ $r->intro_sub_title_one ?? '' }}
                                                    <br />
                                                    {{ $r->intro_sub_title_two ?? '' }}
                                                </td>
                                                <td><img width="50px" src="{{ $r->chairman_thumb_image ?? '' }}"></td>
                                                <td>{!! wordSummary($r->chairman_speech ?? '', 100) !!}</td>
                                                <td>
                                                    {{ $r->chairman_name ?? '' }}
                                                    <br />
                                                    {{ $r->chairman_designation ?? '' }}
                                                </td>
                                                <td><img width="50px" src="{{ $r->md_thumb_image ?? '' }}"></td>
                                                <td>{!! wordSummary($r->md_speech ?? '', 100) !!}</td>
                                                <td>
                                                    {{ $r->md_name ?? '' }}
                                                    <br />
                                                    {{ $r->md_designation ?? '' }}
                                                </td>
                                                <td><img width="50px" src="{{ $r->annual_report_banner_image ?? '' }}">
                                                </td>
                                                <td><img width="50px" src="{{ $r->mhi_banner_image ?? '' }}"></td>
                                                <td><img width="50px" src="{{ $r->annually_serve ?? '' }}"></td>
                                                <td>{{ $r->work_together_title ?? '' }}</td>
                                                <td>{!! wordSummary($r->work_together_description ?? '', 100) !!}</td>
                                                <td><img width="50px" src="{{ $r->work_together_image ?? '' }}"></td>
                                                <td>
                                                    <form action="/admin/home-contents/{{ $r->id }}" method="POST">
                                                        @csrf
                                                        @method('delete')
                                                        @can('home-content.edit')
                                                            <a class="btn btn-sm btn-primary"
                                                                href="/admin/home-contents/{{ $r->id }}/edit"><i
                                                                    class="fa fa-edit "></i></a>
                                                        @endcan
                                                        {{-- <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Do you want to delete the item?')"><i
                                                                class="fa fa-trash "></i></button> --}}
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="16" class="text-center font-weight-bold text-primary">No data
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
