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
                                <h3 class="card-title"><i class="fa fa-edit"></i> Corporate Content Update Form
                                    <span class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ url('/admin/corporate-contents') }}">Corporate Content List</a>
                                    </span>
                                </h3>
                            </div>

                            <div class="card-body">
                                <form class="form-horizontal" role="form" method="POST"
                                    action="/admin/corporate-contents/{{ $row->id }}" enctype="multipart/form-data">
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
                                            @error('banner_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="banner_description">Banner
                                            Description</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="banner_description"
                                                name="banner_description"
                                                value="{{ old('banner_description', $row->banner_description ?? '') }}">
                                            @error('banner_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="people_culture_title_one">People
                                            Culture Title One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="people_culture_title_one"
                                                name="people_culture_title_one"
                                                value="{{ old('people_culture_title_one', $row->people_culture_title_one ?? '') }}">
                                            @error('people_culture_title_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="people_culture_title_two">People
                                            Culture Title Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="people_culture_title_two"
                                                name="people_culture_title_two"
                                                value="{{ old('people_culture_title_two', $row->people_culture_title_two ?? '') }}">
                                            @error('people_culture_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="people_culture_description">People
                                            Culture Description</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="people_culture_description"
                                                name="people_culture_description"
                                                value="{{ old('people_culture_description', $row->people_culture_description ?? '') }}">
                                            @error('people_culture_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="people_culture_point_one">People
                                            Culture Point One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="people_culture_point_one"
                                                name="people_culture_point_one"
                                                value="{{ old('people_culture_point_one', $row->people_culture_point_one ?? '') }}">
                                            @error('people_culture_point_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="people_culture_point_two">People
                                            Culture Point Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="people_culture_point_two"
                                                name="people_culture_point_two"
                                                value="{{ old('people_culture_point_two', $row->people_culture_point_two ?? '') }}">
                                            @error('people_culture_point_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="people_culture_point_three">People
                                            Culture Point Three</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="people_culture_point_three"
                                                name="people_culture_point_three"
                                                value="{{ old('people_culture_point_three', $row->people_culture_point_three ?? '') }}">
                                            @error('people_culture_point_three')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="people_culture_point_four">People
                                            Culture Point Four</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="people_culture_point_four"
                                                name="people_culture_point_four"
                                                value="{{ old('people_culture_point_four', $row->people_culture_point_four ?? '') }}">
                                            @error('people_culture_point_four')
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
