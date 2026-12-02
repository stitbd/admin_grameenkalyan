@extends('layout.default')

@section('content')
    @parent

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Roles List</h1>
                        @include('common.msg')
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                            <li class="breadcrumb-item active">Roles List</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Roles List</h3>
                        @can('role.create')
                            <div class="float-right">
                                <a class="btn btn-sm btn-primary" href="{{ route('role.create') }}">Create New Role</a>
                            </div>
                        @endcan
                    </div>
                    <div class="card-body">
                        <table id="rolesTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Serial No</th>
                                    <th>Name</th>
                                    {{-- <th>Guard Name</th> --}}
                                    {{-- <th style="width:50%">Permission</th> --}}
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($roles as $role)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $role->name }}</td>
                                        {{-- <td>{{ $role->guard_name }}</td> --}}
                                        {{-- <td>
                                            @foreach ($role->permissions as $perm)
                                                <span class="badge badge-primary mb-1">{{ $perm->name }}</span>
                                            @endforeach
                                        </td> --}}
                                        <td>{{ $role->created_at ? $role->created_at->format('d M, Y') : '' }}</td>
                                        <td>
                                            @if (!in_array($role->name, ['Developer']))
                                                @can('role.edit')
                                                    <a class="btn btn-sm btn-info" href="{{ route('role.edit', $role->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endcan
                                                @can('role.delete')
                                                    @if ($role->name != 'Super Admin')
                                                        <form action="{{ route('role.destroy', $role->id) }}" method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Are you sure you want to delete?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-danger"><i
                                                                    class="fas fa-trash"></i></button>
                                                        </form>
                                                    @endif
                                                @endcan
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('script')
    @parent
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        $(function() {
            $("#rolesTable").DataTable({
                responsive: true,
                autoWidth: false
            });
        });
    </script>
@endsection
