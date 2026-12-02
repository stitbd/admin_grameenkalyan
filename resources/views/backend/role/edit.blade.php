@extends('layout.default')

@section('content')
    @parent

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        @include('common.msg')
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Role</h3>
                    </div>
                    <form method="POST" action="{{ route('role.update', $role->id) }}">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $role->name) }}"
                                    {{ in_array($role->name, ['Super Admin', 'Developer']) ? 'readonly' : '' }}>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="checkAll">
                                    <label class="custom-control-label font-weight-bold" for="checkAll">All</label>
                                </div>
                            </div>

                            @foreach ($groups as $group => $perms)
                                <hr>
                                <div class="row permission-group mb-2">
                                    <div class="col-sm-3">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input group-check"
                                                id="group_{{ $loop->index }}">
                                            <label class="custom-control-label font-weight-bold"
                                                for="group_{{ $loop->index }}">{{ $group }}</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-9">
                                        @foreach ($perms as $perm)
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input perm-check"
                                                    name="permissions[]" value="{{ $perm->id }}"
                                                    id="perm_{{ $perm->id }}"
                                                    {{ in_array($perm->id, old('permissions', $assigned)) ? 'checked' : '' }}>
                                                <label class="custom-control-label"
                                                    for="perm_{{ $perm->id }}">{{ $perm->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('role.index') }}" class="btn btn-default">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var checkAll = document.getElementById('checkAll');
            var groups = document.querySelectorAll('.permission-group');
            var allPerms = document.querySelectorAll('.perm-check');

            function syncGroup(group) {
                var perms = group.querySelectorAll('.perm-check');
                var checked = group.querySelectorAll('.perm-check:checked');
                group.querySelector('.group-check').checked = perms.length > 0 && perms.length === checked.length;
            }

            function syncAll() {
                var checked = document.querySelectorAll('.perm-check:checked');
                checkAll.checked = allPerms.length > 0 && allPerms.length === checked.length;
            }

            // All checkbox
            checkAll.addEventListener('change', function() {
                allPerms.forEach(function(p) {
                    p.checked = checkAll.checked;
                });
                document.querySelectorAll('.group-check').forEach(function(g) {
                    g.checked = checkAll.checked;
                });
            });

            groups.forEach(function(group) {
                // group checkbox
                group.querySelector('.group-check').addEventListener('change', function() {
                    var state = this.checked;
                    group.querySelectorAll('.perm-check').forEach(function(p) {
                        p.checked = state;
                    });
                    syncAll();
                });

                // single permission checkbox
                group.querySelectorAll('.perm-check').forEach(function(p) {
                    p.addEventListener('change', function() {
                        syncGroup(group);
                        syncAll();
                    });
                });

                // initial state
                syncGroup(group);
            });

            syncAll();
        });
    </script>
@endsection
