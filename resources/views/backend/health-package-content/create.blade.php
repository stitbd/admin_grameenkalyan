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
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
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
                                <h3 class="card-title"><i class="fa fa-plus"></i> Health Package Content Create Form
                                    <span class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ url('/admin/health-package-content') }}">Content List</a>
                                    </span>
                                </h3>
                            </div>
                            <form class="form-horizontal" method="POST" action="{{ url('/admin/health-package-content') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="banner_image">Banner Image</label>
                                        <div class="col-md-10">
                                            <input type="file" name="banner_image" id="banner_image" accept="image/*" />
                                            <small class="form-text text-muted">jpeg, jpg, png, webp</small>
                                            @error('banner_image')
                                                <small class="text-danger d-block">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="banner_title">Banner Title</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('banner_title') is-invalid @enderror"
                                                name="banner_title" id="banner_title" value="{{ old('banner_title') }}"
                                                maxlength="255">
                                            @error('banner_title')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="banner_subtitle">Banner Subtitle</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('banner_subtitle') is-invalid @enderror"
                                                name="banner_subtitle" id="banner_subtitle"
                                                value="{{ old('banner_subtitle') }}" maxlength="255">
                                            @error('banner_subtitle')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Main Content</h5>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="heading">Heading</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('heading') is-invalid @enderror" name="heading"
                                                id="heading" value="{{ old('heading') }}" maxlength="255">
                                            @error('heading')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="title_one">Title One</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('title_one') is-invalid @enderror"
                                                name="title_one" id="title_one" value="{{ old('title_one') }}"
                                                maxlength="255">
                                            @error('title_one')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="title_two">Title Two</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('title_two') is-invalid @enderror"
                                                name="title_two" id="title_two" value="{{ old('title_two') }}"
                                                maxlength="255">
                                            @error('title_two')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="description">Description</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                                rows="4">{{ old('description') }}</textarea>
                                            @error('description')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Features</h5>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="feature_one">Feature One</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('feature_one') is-invalid @enderror"
                                                name="feature_one" id="feature_one" value="{{ old('feature_one') }}"
                                                maxlength="255">
                                            @error('feature_one')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="feature_two">Feature Two</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('feature_two') is-invalid @enderror"
                                                name="feature_two" id="feature_two" value="{{ old('feature_two') }}"
                                                maxlength="255">
                                            @error('feature_two')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="feature_three">Feature Three</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('feature_three') is-invalid @enderror"
                                                name="feature_three" id="feature_three"
                                                value="{{ old('feature_three') }}" maxlength="255">
                                            @error('feature_three')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Health Card</h5>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="health_card_title">Health Card
                                            Title</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('health_card_title') is-invalid @enderror"
                                                name="health_card_title" id="health_card_title"
                                                value="{{ old('health_card_title') }}" maxlength="255">
                                            @error('health_card_title')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="health_card_description">Health Card
                                            Description</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control @error('health_card_description') is-invalid @enderror" name="health_card_description"
                                                id="health_card_description" rows="4">{{ old('health_card_description') }}</textarea>
                                            @error('health_card_description')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Custom Package</h5>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="custom_package_title">Custom Package
                                            Title</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('custom_package_title') is-invalid @enderror"
                                                name="custom_package_title" id="custom_package_title"
                                                value="{{ old('custom_package_title') }}" maxlength="255">
                                            @error('custom_package_title')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="custom_package_description">Custom
                                            Package Description</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control @error('custom_package_description') is-invalid @enderror"
                                                name="custom_package_description" id="custom_package_description" rows="4">{{ old('custom_package_description') }}</textarea>
                                            @error('custom_package_description')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="custom_package_button_text">Button
                                            Text</label>
                                        <div class="col-md-10">
                                            <input type="text"
                                                class="form-control @error('custom_package_button_text') is-invalid @enderror"
                                                name="custom_package_button_text" id="custom_package_button_text"
                                                value="{{ old('custom_package_button_text') }}" maxlength="255">
                                            @error('custom_package_button_text')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Create</button>
                                    <a href="{{ url('/admin/health-package-content') }}"
                                        class="btn btn-default">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
