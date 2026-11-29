{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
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
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-edit"></i> Doctor Consultation Charge Update Form
                                    <span class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ url('/admin/doctor-consultation-charge') }}">Doctor Consultation
                                            Charge List</a>
                                    </span>
                                </h3>
                            </div>
                            <div class="card-body">
                                <form class="form-horizontal" role="form" method="POST"
                                    action="/admin/doctor-consultation-charge/{{ $row->id }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="amount">Amount <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="number" step="0.01" min="0" class="form-control"
                                                name="amount" id="amount" value="{{ old('amount', $row->amount) }}"
                                                required>
                                            @error('amount')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="status">Status <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <select name="status" id="status" class="form-control" required>
                                                <option value="">-- Select Status --</option>
                                                <option value="1"
                                                    {{ old('status', $row->status) == 1 ? 'selected' : '' }}>Included
                                                </option>
                                                <option value="2"
                                                    {{ old('status', $row->status) == 2 ? 'selected' : '' }}>Optional
                                                </option>
                                                <option value="3"
                                                    {{ old('status', $row->status) == 3 ? 'selected' : '' }}>Free</option>
                                            </select>
                                            @error('status')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-10 offset-md-2">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
