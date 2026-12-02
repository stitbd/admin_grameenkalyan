{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')

    {{-- Dashboard 1 --}}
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
                            <li class="breadcrumb-item active">User</li>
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
                                <h3 class="card-title"> <i class="fa fa-list"></i> User List </h3>
                                <div class="float-right">
                                    <form action="" method="get">
                                        <div class="input-group pr-2 col-sm-12">
                                            <input type="text" name="q" value="{{ request('q') }}"
                                                class="form-control form-control-sm" placeholder="Search...">
                                            <div class="input-group-append">
                                                <button class="btn btn-sm btn-primary" type="submit">Find</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                @can('user.create')
                                    <div class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary" href="{{ url('/admin/user/create') }}">Create New</a>
                                    </div>
                                @endcan
                            </div>

                            <div class="card-body">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            @canany(['user.edit', 'user.delete'])
                                                <th style="width:184px">Operation</th>
                                            @endcanany
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($rows as $r)
                                            <tr>
                                                <td>{{ $rows->firstItem() + $loop->index }}.</td>
                                                <td>{{ $r->name }}</td>
                                                <td>{{ $r->email }}</td>
                                                <td>
                                                    @forelse($r->roles as $role)
                                                        <span class="badge badge-info">{{ $role->name }}</span>
                                                    @empty
                                                        <span class="text-muted">No role</span>
                                                    @endforelse
                                                </td>
                                                @canany(['user.edit', 'user.delete'])
                                                    <td>
                                                        <form action="/admin/user/{{ $r->id }}" method="POST"
                                                            onsubmit="return confirm('Do you want to delete the item?')">
                                                            @csrf
                                                            @method('delete')

                                                            @can('user.edit')
                                                                @if ($r->is_active)
                                                                    <a class="btn-sm btn-success"
                                                                        href="/admin/user/{{ $r->id }}?active=false">Active</a>
                                                                @else
                                                                    <a class="btn-sm btn-warning"
                                                                        href="/admin/user/{{ $r->id }}?active=true">Inactive</a>
                                                                @endif

                                                                <a class="btn btn-sm btn-primary"
                                                                    href="/admin/user/{{ $r->id }}/edit"><i
                                                                        class="fa fa-edit"></i></a>
                                                            @endcan

                                                            @can('user.delete')
                                                                <button type="submit" class="btn btn-sm btn-danger"><i
                                                                        class="fa fa-trash"></i></button>
                                                            @endcan
                                                        </form>
                                                    </td>
                                                @endcanany
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5">No data found!</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div>{!! $rows->render() !!}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
