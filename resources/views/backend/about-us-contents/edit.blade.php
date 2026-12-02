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
                                <h3 class="card-title"><i class="fa fa-edit"></i> About Us Content Update Form
                                    <span class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary" href="{{ url('/admin/about-us') }}">About Us
                                            Content List</a>
                                    </span>
                                </h3>

                            </div>

                            <div class="card-body">
                                <form class="form-horizontal" role="form" method="POST"
                                    action="/admin/about-us/{{ $row->id }}" enctype="multipart/form-data">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    {{ method_field('PUT') }}

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="title">Title </label>
                                        <div class="col-md-10">
                                            <textarea type="text" class="form-control rich_editor" name="title">{{ old('title', $row->title ?? '') }}</textarea>
                                            <small class="form-text text-muted"></small>
                                            @error('title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="banner_image">Banner Image <span
                                                class="text-danger">*</span></label>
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
                                        <label class="col-md-2 control-label">Mission Vision title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="mission_vision_title"
                                                value="{{ old('mission_vision_title', $row->mission_vision_title ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('mission_vision_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Mission Vision Subtitle</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="mission_vision_subtitle"
                                                value="{{ old('mission_vision_subtitle', $row->mission_vision_subtitle ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('mission_vision_subtitle')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Mission<span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="mission"
                                                value="{{ old('mission', $row->mission ?? '') }}" required>
                                            <small class="form-text text-muted"></small>
                                            @error('mission')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Vision<span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="vision"
                                                value="{{ old('vision', $row->vision ?? '') }}" required>
                                            <small class="form-text text-muted"></small>
                                            @error('vision')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="impact_areas_title_one">Impact Areas
                                            Title One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="impact_areas_title_one"
                                                name="impact_areas_title_one"
                                                value="{{ old('impact_areas_title_one', $row->impact_areas_title_one ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('impact_areas_title_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="impact_areas_title_two">Impact Areas
                                            Title Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="impact_areas_title_two"
                                                name="impact_areas_title_two"
                                                value="{{ old('impact_areas_title_two', $row->impact_areas_title_two ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('impact_areas_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="impact_areas_title_three">Impact Areas
                                            Title Three</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="impact_areas_title_three"
                                                name="impact_areas_title_three"
                                                value="{{ old('impact_areas_title_three', $row->impact_areas_title_three ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('impact_areas_title_three')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="story_of_inception_title">Story of
                                            Inception Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="story_of_inception_title"
                                                name="story_of_inception_title"
                                                value="{{ old('story_of_inception_title', $row->story_of_inception_title ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('story_of_inception_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="our_production_title">Our Production
                                            Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="our_production_title"
                                                name="our_production_title"
                                                value="{{ old('our_production_title', $row->our_production_title ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('our_production_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="our_production_subtitle">Our Production
                                            Subtitle</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="our_production_subtitle"
                                                name="our_production_subtitle"
                                                value="{{ old('our_production_subtitle', $row->our_production_subtitle ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('our_production_subtitle')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="board_members_title">Board Members
                                            Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="board_members_title"
                                                name="board_members_title"
                                                value="{{ old('board_members_title', $row->board_members_title ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('board_members_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Company Intro Title<span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="company_intro_title"
                                                value="{{ old('company_intro_title', $row->company_intro_title ?? '') }}"
                                                required>
                                            <small class="form-text text-muted"></small>
                                            @error('company_intro_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="company_intro_description">Company
                                            Intro
                                            Description </label>
                                        <div class="col-md-10">
                                            <textarea type="text" class="form-control rich_editor" name="company_intro_description">{{ old('company_intro_description', $row->company_intro_description ?? '') }}</textarea>
                                            <small class="form-text text-muted"></small>
                                            @error('company_intro_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="inception_banner_image">Inception
                                            Banner Image <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="inception_banner_image"
                                                id="inception_banner_image" accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->inception_banner_image ?? '')
                                                <img width="80px" src="{{ $row->inception_banner_image ?? '' }}">
                                            @endif
                                            @error('inception_banner_image')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Inception Title <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="inception_title"
                                                value="{{ old('inception_title', $row->inception_title ?? '') }}"
                                                required>
                                            <small class="form-text text-muted"></small>
                                            @error('inception_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="inception_details">Inception Details
                                        </label>
                                        <div class="col-md-10">
                                            <textarea type="text" class="form-control rich_editor" name="inception_details">{{ old('inception_details', $row->inception_details ?? '') }}</textarea>
                                            <small class="form-text text-muted"></small>
                                            @error('inception_details')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Presence Title <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="presence_title"
                                                value="{{ old('presence_title', $row->presence_title ?? '') }}" required>
                                            <small class="form-text text-muted"></small>
                                            @error('presence_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Presence Sub-Title <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="presence_sub_title"
                                                value="{{ old('presence_sub_title', $row->presence_sub_title ?? '') }}"
                                                required>
                                            <small class="form-text text-muted"></small>
                                            @error('presence_sub_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="presence_banner_image">Presence Banner
                                            Image <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="presence_banner_image" id="presence_banner_image"
                                                accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->presence_banner_image ?? '')
                                                <img width="80px" src="{{ $row->presence_banner_image ?? '' }}">
                                            @endif
                                            @error('presence_banner_image')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="presence_details">Presence Details
                                        </label>
                                        <div class="col-md-10">
                                            <textarea type="text" class="form-control rich_editor" name="presence_details">{{ old('presence_details', $row->presence_details ?? '') }}</textarea>
                                            <small class="form-text text-muted"></small>
                                            @error('presence_details')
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
