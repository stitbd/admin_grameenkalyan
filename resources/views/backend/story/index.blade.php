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
                            <li class="breadcrumb-item active">Story</li>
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
                                <h3 class="card-title"> <i class="fa fa-list"></i> Story List </h3>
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
                                @can('story.create')
                                    <div class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary" href="{{ url('/admin/story/create') }}">Create New</a>
                                    </div>
                                @endcan

                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table class="table table-bordered table-striped table-responsive-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Thumb Image</th>
                                            <th>Banner Image</th>
                                            <th>Title</th>
                                            <th>Category</th>
                                            @canany(['story.edit', 'story.delete'])
                                                <th style="width:184px">Action</th>
                                            @endcanany
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $index = 1;
                                        
                                        ?>
                                        @forelse($rows as $r)
                                            <tr>
                                                <td>{{ $index++ }}.</td>
                                                <td><img width="50px" src="{{ $r->thumb_image ?? '' }}"></td>
                                                <td><img width="50px" src="{{ $r->banner_image ?? '' }}"></td>
                                                <td>{{ $r->title ?? '' }}</td>
                                                <td>{{ $r->getCategory->name ?? 'No Category' }}</td>
                                                @canany(['story.edit', 'story.delete'])
                                                    <td>
                                                        <form action="/admin/story/{{ $r->id }}" method="POST">
                                                            @csrf
                                                            @method('delete')
                                                            @can('story.edit')
                                                                <a class="btn btn-sm btn-primary"
                                                                    href="/admin/story/{{ $r->id }}/edit"><i
                                                                        class="fa fa-edit "></i></a>
                                                            @endcan
                                                            @can('story.delete')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    onclick="return confirm('Do you want to delete the item?')"><i
                                                                        class="fa fa-trash "></i></button>
                                                            @endcan
                                                        </form>
                                                    </td>
                                                @endcanany
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6">No data found!</td>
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
