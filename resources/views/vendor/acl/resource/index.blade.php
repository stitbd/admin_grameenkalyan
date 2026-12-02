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
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Resource</li>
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
                                <div class="d-flex flex-wrap align-items-center justify-content-between">
                                    <h3 class="card-title mb-2 mb-md-0">Resource List</h3>

                                    <div class="d-flex flex-wrap align-items-center">
                                        {{-- Buttons --}}
                                        <div class="mr-2 mb-2 mb-md-0">
                                            <a class="btn btn-sm btn-primary" href="{{ url('/resource/create') }}">Create
                                                New</a>
                                            <a class="btn btn-sm btn-success" href="/rearrange-resource">Re-Generate
                                                Resource</a>
                                        </div>

                                        {{-- Search --}}
                                        <form action="" method="get" class="mb-2 mb-md-0">
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="q" value="{{ old('q', request('q')) }}"
                                                    class="form-control" placeholder="Search..." aria-label="Search...">
                                                <div class="input-group-append">
                                                    <button class="btn btn-primary" type="submit">Find</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-header -->

                            <div class="card-body p-2 p-md-3">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-bordered table-striped text-nowrap">
                                        <thead>
                                            <tr>
                                                <th style="width:50px">#</th>
                                                <th>Name</th>
                                                <th>Controller</th>
                                                <th>Action</th>
                                                <th style="width:130px">Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($rows as $r)
                                                <tr>
                                                    <td>{{ $rows->firstItem() + $loop->index }}.</td>
                                                    <td>{{ $r->name }}</td>
                                                    <td>{{ $r->controller }}</td>
                                                    <td>{{ $r->action }}</td>
                                                    <td>
                                                        <a class="btn btn-sm btn-primary"
                                                            href="{{ url('/resource/edit', ['id' => $r->resource_id]) }}">Edit</a>
                                                        <a class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Are you sure you want to delete?')"
                                                            href="{{ url('/resource/destroy', ['id' => $r->resource_id]) }}">Delete</a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">No data found!</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="card-footer clearfix">
                                <div class="float-right">
                                    {{ $rows->appends(request()->query())->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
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
@section('script')
    @parent
    <!-- jQuery 3 -->

    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <!--<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>-->

    <script>
        $(function() {
            $("#example1").DataTable({
                "responsive": true,
                "autoWidth": false
            });
            //        $('#example2').DataTable({
            //            "paging": true,
            //            "lengthChange": false,
            //            "searching": false,
            //            "ordering": true,
            //            "info": true,
            //            "autoWidth": false,
            //            "responsive": true,
            //        });
        });
    </script>
@endsection
