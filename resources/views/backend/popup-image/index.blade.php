{{-- Extends layout --}}
@extends('layout.default')

@section('content')
    @parent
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
                            <li class="breadcrumb-item active">Popup Image</li>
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
                                <h3 class="card-title"><i class="fa fa-list"></i> Popup Image List</h3>
                                @can('popup-image.create')
                                    <div class="float-right">
                                        <a class="btn btn-sm btn-primary" href="{{ url('/admin/popup-image/create') }}">Create
                                            New</a>
                                    </div>
                                @endcan
                            </div>

                            <div class="card-body">
                                <table class="table table-bordered table-striped table-responsive-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Serial No</th>
                                            <th>Image</th>
                                            @canany(['popup-image.edit', 'popup-image.delete'])
                                                <th style="width:184px">Action</th>
                                            @endcanany
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($rows as $r)
                                            <tr>
                                                <td>{{ $rows->firstItem() + $loop->index }}.</td>
                                                <td>{{ $r->serial_no }}</td>
                                                <td><img src="{{ $r->image }}" width="80px"></td>
                                                @canany(['popup-image.edit', 'popup-image.delete'])
                                                    <td>
                                                        <form action="/admin/popup-image/{{ $r->id }}" method="POST">
                                                            @csrf
                                                            @method('delete')
                                                            @can('popup-image.edit')
                                                                <a class="btn btn-sm btn-primary"
                                                                    href="/admin/popup-image/{{ $r->id }}/edit"><i
                                                                        class="fa fa-edit"></i></a>
                                                            @endcan
                                                            @can('popup-image.delete')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    onclick="return confirm('Do you want to delete the item?')"><i
                                                                        class="fa fa-trash"></i></button>
                                                            @endcan
                                                        </form>
                                                    </td>
                                                @endcanany
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4">No data found!</td>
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

@section('styles')
    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('scripts')
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/pages/crud/datatables/basic/basic.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
@endsection
