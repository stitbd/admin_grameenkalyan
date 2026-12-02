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
                                <h3 class="card-title"><i class="fa fa-edit"></i> Health Force Content Update Form
                                    <span class="pr-2 float-right">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ url('/admin/health-force-contents') }}">Health Force Content List</a>
                                    </span>
                                </h3>
                            </div>

                            <div class="card-body">
                                <form class="form-horizontal" role="form" method="POST"
                                    action="/admin/health-force-contents/{{ $row->id }}" enctype="multipart/form-data">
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
                                        <label class="col-md-2 control-label" for="banner_sub_title">Banner Sub
                                            Title</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="banner_sub_title"
                                                name="banner_sub_title"
                                                value="{{ old('banner_sub_title', $row->banner_sub_title ?? '') }}">
                                            @error('banner_sub_title')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="about_description">About
                                            Description</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" id="about_description" name="about_description" rows="5">{{ old('about_description', $row->about_description ?? '') }}</textarea>
                                            @error('about_description')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="team_group_heading_one">Team Group
                                            Heading One</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="team_group_heading_one"
                                                name="team_group_heading_one"
                                                value="{{ old('team_group_heading_one', $row->team_group_heading_one ?? '') }}">
                                            @error('team_group_heading_one')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="team_group_heading_two">Team Group
                                            Heading Two</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="team_group_heading_two"
                                                name="team_group_heading_two"
                                                value="{{ old('team_group_heading_two', $row->team_group_heading_two ?? '') }}">
                                            @error('team_group_heading_two')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="team_group_heading_three">Team Group
                                            Heading Three</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="team_group_heading_three"
                                                name="team_group_heading_three"
                                                value="{{ old('team_group_heading_three', $row->team_group_heading_three ?? '') }}">
                                            @error('team_group_heading_three')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="team_group_heading_four">Team Group
                                            Heading Four</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="team_group_heading_four"
                                                name="team_group_heading_four"
                                                value="{{ old('team_group_heading_four', $row->team_group_heading_four ?? '') }}">
                                            @error('team_group_heading_four')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="team_group_heading_five">Team Group
                                            Heading Five</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="team_group_heading_five"
                                                name="team_group_heading_five"
                                                value="{{ old('team_group_heading_five', $row->team_group_heading_five ?? '') }}">
                                            @error('team_group_heading_five')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="team_group_heading_six">Team Group
                                            Heading Six</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="team_group_heading_six"
                                                name="team_group_heading_six"
                                                value="{{ old('team_group_heading_six', $row->team_group_heading_six ?? '') }}">
                                            @error('team_group_heading_six')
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
