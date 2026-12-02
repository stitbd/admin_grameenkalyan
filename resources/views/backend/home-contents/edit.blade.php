{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    {{-- Dashboard 1 --}}
    @parent

    <div class="content-wrapper">
        <!--    <section class="content-header">-->
        <!--        <div class="container-fluid">-->
        <!--            <div class="row mb-2">-->
        <!--                <div class="col-sm-12">-->
        <!--                    @include('common.msg')-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </section>-->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-edit"></i> Home Content Update Form
                                    <span class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary" href="{{ url('/admin/home-contents') }}">Home
                                            Content List</a>
                                    </span>
                                </h3>

                            </div>

                            <div class="card-body">
                                <form class="form-horizontal" role="form" method="POST"
                                    action="/admin/home-contents/{{ $row->id }}" enctype="multipart/form-data">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    {{ method_field('PUT') }}

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="navbar_logo">Logo <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="navbar_logo" id="navbar_logo" accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->navbar_logo ?? '')
                                                <img width="80px" src="{{ $row->navbar_logo ?? '' }}">
                                            @endif
                                            @error('navbar_logo')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="badge_image">Badge Image <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="badge_image" id="badge_image" accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->badge_image ?? '')
                                                <img width="80px" src="{{ $row->badge_image ?? '' }}">
                                            @endif
                                            @error('badge_image')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    {{-- NEWS & EVENTS --}}
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">News & Events Heading</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="news_events_heading"
                                                value="{{ old('news_events_heading', $row->news_events_heading ?? '') }}">
                                            @error('news_events_heading')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">News & Events Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="news_events_title"
                                                value="{{ old('news_events_title', $row->news_events_title ?? '') }}">
                                            @error('news_events_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="news_events_description">News & Events
                                            Description</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" rows="4" name="news_events_description" id="news_events_description">{{ old('news_events_description', $row->news_events_description ?? '') }}</textarea>
                                            @error('news_events_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">News & Events Button Text</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="news_events_button_text"
                                                value="{{ old('news_events_button_text', $row->news_events_button_text ?? '') }}">
                                            @error('news_events_button_text')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- VIDEOS --}}
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Videos Heading</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="videos_heading"
                                                value="{{ old('videos_heading', $row->videos_heading ?? '') }}">
                                            @error('videos_heading')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Videos Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="videos_title"
                                                value="{{ old('videos_title', $row->videos_title ?? '') }}">
                                            @error('videos_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="videos_description">Videos
                                            Description</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" rows="4" name="videos_description" id="videos_description">{{ old('videos_description', $row->videos_description ?? '') }}</textarea>
                                            @error('videos_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Videos Button Text</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="videos_button_text"
                                                value="{{ old('videos_button_text', $row->videos_button_text ?? '') }}">
                                            @error('videos_button_text')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Journey Title <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="journey_title"
                                                value="{{ old('journey_title', $row->journey_title ?? '') }}" required>
                                            <small class="form-text text-muted"></small>
                                            @error('journey_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Intro Title <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="intro_title"
                                                value="{{ old('intro_title', $row->intro_title ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('intro_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Intro Sub Title One<span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="intro_sub_title_one"
                                                value="{{ old('intro_sub_title_one', $row->intro_sub_title_one ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('intro_sub_title_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Intro Sub Title Two<span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="intro_sub_title_two"
                                                value="{{ old('intro_sub_title_two', $row->intro_sub_title_two ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('intro_sub_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="intro_sub_title_three">Intro Sub Title
                                            Three<span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" name="intro_sub_title_three" id="intro_sub_title_three" rows="4">{{ old('intro_sub_title_three', $row->intro_sub_title_three ?? '') }}</textarea>
                                            @error('intro_sub_title_three')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="chairman_thumb_image">Chairman Thumb
                                            Image <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="chairman_thumb_image" id="chairman_thumb_image"
                                                accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->chairman_thumb_image ?? '')
                                                <img width="80px" src="{{ $row->chairman_thumb_image ?? '' }}">
                                            @endif
                                            @error('chairman_thumb_image')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="chairman_speech">Chairman Speech
                                        </label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="chairman_speech"
                                                value="{{ old('chairman_speech', $row->chairman_speech) }}" />
                                            <small class="form-text text-muted"></small>
                                            @error('chairman_speech')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Chairman Name <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="chairman_name"
                                                value="{{ old('chairman_name', $row->chairman_name ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('chairman_name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Chairman Designation <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="chairman_designation"
                                                value="{{ old('chairman_designation', $row->chairman_designation ?? '') }}" />
                                            <small class="form-text text-muted"></small>
                                            @error('chairman_designation')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="md_thumb_image">MD Thumb Image <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="md_thumb_image" id="md_thumb_image"
                                                accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->md_thumb_image ?? '')
                                                <img width="80px" src="{{ $row->md_thumb_image ?? '' }}">
                                            @endif
                                            @error('md_thumb_image')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="md_speech">MD Speech </label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="md_speech"
                                                value="{{ old('md_speech', $row->md_speech) }}" />
                                            <small class="form-text text-muted"></small>
                                            @error('md_speech')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">MD Name <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="md_name"
                                                value="{{ old('md_name', $row->md_name ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('md_name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">MD Designation <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="md_designation"
                                                value="{{ old('md_designation', $row->md_designation ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('md_designation')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Annual Report Text </label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="annual_report_text"
                                                value="{{ old('annual_report_text', $row->annual_report_text ?? '') }}">
                                            <small class="form-text text-muted"></small>
                                            @error('annual_report_text')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="annual_report_banner_image">Annual
                                            Report Banner Image <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="annual_report_banner_image"
                                                id="annual_report_banner_image" accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->annual_report_banner_image ?? '')
                                                <img width="80px" src="{{ $row->annual_report_banner_image ?? '' }}">
                                            @endif
                                            @error('annual_report_banner_image')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Health Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_health_title"
                                                value="{{ old('micro_health_title', $row->micro_health_title ?? '') }}">
                                            @error('micro_health_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Health Sub Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_health_sub_title"
                                                value="{{ old('micro_health_sub_title', $row->micro_health_sub_title ?? '') }}">
                                            @error('micro_health_sub_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Sub Title One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_sub_title_one"
                                                value="{{ old('micro_sub_title_one', $row->micro_sub_title_one ?? '') }}">
                                            @error('micro_sub_title_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Sub Title Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_sub_title_two"
                                                value="{{ old('micro_sub_title_two', $row->micro_sub_title_two ?? '') }}">
                                            @error('micro_sub_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Button Text</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_button_text"
                                                value="{{ old('micro_button_text', $row->micro_button_text ?? '') }}">
                                            @error('micro_button_text')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Feature One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_feature_one"
                                                value="{{ old('micro_feature_one', $row->micro_feature_one ?? '') }}">
                                            @error('micro_feature_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Feature Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_feature_two"
                                                value="{{ old('micro_feature_two', $row->micro_feature_two ?? '') }}">
                                            @error('micro_feature_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Feature Three</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_feature_three"
                                                value="{{ old('micro_feature_three', $row->micro_feature_three ?? '') }}">
                                            @error('micro_feature_three')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Micro Feature Four</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="micro_feature_four"
                                                value="{{ old('micro_feature_four', $row->micro_feature_four ?? '') }}">
                                            @error('micro_feature_four')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="mhi_banner_image">Micro Health
                                            Insuarance Banner Image <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="mhi_banner_image" id="mhi_banner_image"
                                                accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->mhi_banner_image ?? '')
                                                <img width="80px" src="{{ $row->mhi_banner_image ?? '' }}">
                                            @endif
                                            @error('mhi_banner_image')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Seven Principles Heading</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="seven_principles_heading"
                                                value="{{ old('seven_principles_heading', $row->seven_principles_heading ?? '') }}">
                                            @error('seven_principles_heading')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Seven Principles Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="seven_principles_title"
                                                value="{{ old('seven_principles_title', $row->seven_principles_title ?? '') }}">
                                            @error('seven_principles_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Seven Principles Title Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="seven_principles_title_two"
                                                value="{{ old('seven_principles_title_two', $row->seven_principles_title_two ?? '') }}">
                                            @error('seven_principles_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="seven_principles_description">Seven
                                            Principles Description</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" rows="4" name="seven_principles_description" id="seven_principles_description">{{ old('seven_principles_description', $row->seven_principles_description ?? '') }}</textarea>
                                            @error('seven_principles_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Stories Heading</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="stories_heading"
                                                value="{{ old('stories_heading', $row->stories_heading ?? '') }}">
                                            @error('stories_heading')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Stories Title One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="stories_title_one"
                                                value="{{ old('stories_title_one', $row->stories_title_one ?? '') }}">
                                            @error('stories_title_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Stories Title Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="stories_title_two"
                                                value="{{ old('stories_title_two', $row->stories_title_two ?? '') }}">
                                            @error('stories_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="stories_description">Stories
                                            Description</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" rows="4" name="stories_description" id="stories_description">{{ old('stories_description', $row->stories_description ?? '') }}</textarea>
                                            @error('stories_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="annually_serve">Annually Serve
                                            Image</label>
                                        <div class="col-md-10">
                                            <input type="file" name="annually_serve" id="annually_serve"
                                                accept="image/*" />
                                            <small class="form-text text-muted">Size should be max:100KB</small>
                                            @if ($row->annually_serve ?? '')
                                                <img width="80px" src="{{ $row->annually_serve ?? '' }}">
                                            @endif
                                            @error('annually_serve')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Work Together Title <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="work_together_title"
                                                value="{{ old('work_together_title', $row->work_together_title ?? '') }}">
                                            @error('work_together_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Work Together Title Two<span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="work_together_title_two"
                                                value="{{ old('work_together_title_two', $row->work_together_title_two ?? '') }}">
                                            @error('work_together_title_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label">Work Together Description <span
                                                class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" rows="4" name="work_together_description">{{ old('work_together_description', $row->work_together_description ?? '') }}</textarea>
                                            @error('work_together_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="work_together_image">Work Together
                                            Image <span class="text-danger">*</span></label>
                                        <div class="col-md-10">
                                            <input type="file" name="work_together_image" id="work_together_image"
                                                accept="image/*" />
                                            {{-- <small class="form-text text-muted">Size should be max:100KB</small> --}}
                                            @if ($row->work_together_image ?? '')
                                                <img width="80px" src="{{ $row->work_together_image ?? '' }}">
                                            @endif
                                            @error('work_together_image')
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
{{-- Styles Section --}}
@section('styles')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">
@endsection

{{-- Scripts Section --}}
@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#intro_sub_title_three').summernote({
                placeholder: 'Write intro sub title three here...',
                height: 250,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript',
                        'subscript', 'clear'
                    ]],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['table', ['table']],
                    ['insert', ['link', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
@endsection
