{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    {{-- Dashboard 1 --}}
    @parent

    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-edit"></i> Healthcare Content Update Form
                                    <span class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ url('/admin/healthcare-contents') }}">Healthcare Content List</a>
                                    </span>
                                </h3>
                            </div>

                            <div class="card-body">
                                <form class="form-horizontal" role="form" method="POST"
                                    action="/admin/healthcare-contents/{{ $row->id }}" enctype="multipart/form-data">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    {{ method_field('PUT') }}

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="banner_image">Banner Image</label>
                                        <div class="col-md-10">
                                            <input type="file" name="banner_image" id="banner_image" accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->banner_image ?? '')
                                                <img width="80px" src="{{ $row->banner_image ?? '' }}">
                                            @endif
                                            @error('banner_image')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="banner_title">Banner Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="banner_title" name="banner_title"
                                                value="{{ old('banner_title', $row->banner_title ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('banner_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="banner_subtitle">Banner
                                            Subtitle</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="banner_subtitle"
                                                name="banner_subtitle"
                                                value="{{ old('banner_subtitle', $row->banner_subtitle ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('banner_subtitle')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="service_heading">Service
                                            Heading</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="service_heading"
                                                name="service_heading"
                                                value="{{ old('service_heading', $row->service_heading ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('service_heading')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="service_title_one">Service Title
                                            One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="service_title_one"
                                                name="service_title_one"
                                                value="{{ old('service_title_one', $row->service_title_one ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('service_title_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="service_title_two">Service Title
                                            Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="service_title_two"
                                                name="service_title_two"
                                                value="{{ old('service_title_two', $row->service_title_two ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('service_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="medical_care_heading">Medical Care
                                            Heading</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="medical_care_heading"
                                                name="medical_care_heading"
                                                value="{{ old('medical_care_heading', $row->medical_care_heading ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('medical_care_heading')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="medical_care_title_one">Medical Care
                                            Title One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="medical_care_title_one"
                                                name="medical_care_title_one"
                                                value="{{ old('medical_care_title_one', $row->medical_care_title_one ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('medical_care_title_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="medical_care_title_two">Medical Care
                                            Title Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="medical_care_title_two"
                                                name="medical_care_title_two"
                                                value="{{ old('medical_care_title_two', $row->medical_care_title_two ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('medical_care_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="medical_care_description">Medical Care
                                            Description</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="medical_care_description"
                                                name="medical_care_description"
                                                value="{{ old('medical_care_description', $row->medical_care_description ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('medical_care_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-10 offset-md-2">
                                            <button type="submit" class="btn btn-primary">
                                                Update
                                            </button>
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
