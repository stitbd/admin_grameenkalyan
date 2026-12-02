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
                                <h3 class="card-title"><i class="fa fa-cog"></i> Setting Update Form</h3>
                            </div>

                            <form class="form-horizontal" method="POST" action="{{ url('/admin/setting/' . $row->id) }}"
                                enctype="multipart/form-data" id="setting-form">
                                @csrf
                                @method('PUT')

                                <div class="card-body">

                                    {{-- Company Name --}}
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="company_name">Company Name</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="company_name" id="company_name"
                                                value="{{ old('company_name', $row->company_name) }}">
                                        </div>
                                    </div>

                                    {{-- Fav Icon --}}
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="fav_icon">Fav Icon</label>
                                        <div class="col-md-10">
                                            <input type="file" name="fav_icon" id="fav_icon" class="img-input"
                                                data-preview="#fav_icon_preview" accept=".jpg,.jpeg,.png,.ico,.svg">
                                            <small class="form-text text-muted">jpg, jpeg, png, ico, svg (max 2MB). Notun
                                                image na dile purano image thakbe</small>
                                            <div class="mt-2">
                                                <img id="fav_icon_preview"
                                                    src="{{ $row->fav_icon ? asset($row->fav_icon) : '' }}" height="40"
                                                    style="{{ $row->fav_icon ? '' : 'display:none' }}">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Logo --}}
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="logo">Logo</label>
                                        <div class="col-md-10">
                                            <input type="file" name="logo" id="logo" class="img-input"
                                                data-preview="#logo_preview" accept=".jpg,.jpeg,.png">
                                            <small class="form-text text-muted">Notun image na dile purano image
                                                thakbe</small>
                                            <div class="mt-2">
                                                <img id="logo_preview" src="{{ $row->logo ? asset($row->logo) : '' }}"
                                                    height="70" style="{{ $row->logo ? '' : 'display:none' }}">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Footer Logo --}}
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="footer_logo">Footer Logo</label>
                                        <div class="col-md-10">
                                            <input type="file" name="footer_logo" id="footer_logo" class="img-input"
                                                data-preview="#footer_logo_preview" accept=".jpg,.jpeg,.png">
                                            <small class="form-text text-muted">Notun image na dile purano image
                                                thakbe</small>
                                            <div class="mt-2">
                                                <img id="footer_logo_preview"
                                                    src="{{ $row->footer_logo ? asset($row->footer_logo) : '' }}"
                                                    height="70" style="{{ $row->footer_logo ? '' : 'display:none' }}">
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Contact Info</h5>

                                    {{-- Email --}}
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="email">Email</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="email" id="email"
                                                value="{{ old('email', $row->email) }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="contact_number_one">Contact Number
                                            1</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="contact_number_one"
                                                id="contact_number_one"
                                                value="{{ old('contact_number_one', $row->contact_number_one) }}">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="contact_number_two">Contact Number
                                            2</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="contact_number_two"
                                                id="contact_number_two"
                                                value="{{ old('contact_number_two', $row->contact_number_two) }}">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="contact_number_three">Contact Number
                                            3</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="contact_number_three"
                                                id="contact_number_three"
                                                value="{{ old('contact_number_three', $row->contact_number_three) }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="helpline">Helpline</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="helpline" id="helpline"
                                                value="{{ old('helpline', $row->helpline) }}">
                                        </div>
                                    </div>

                                    {{-- Address --}}
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="address">Address</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" name="address" id="address" rows="3">{{ old('address', $row->address) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="map_link">Map Link</label>
                                        <div class="col-md-10">
                                            <textarea class="form-control" name="map_link" id="map_link" rows="3">{{ old('address', $row->map_link) }}</textarea>
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Social Links</h5>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="facebook_link">Facebook Link</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="facebook_link"
                                                id="facebook_link" placeholder="https://facebook.com/..."
                                                value="{{ old('facebook_link', $row->facebook_link) }}">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="linkedin_link">LinkedIn Link</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="linkedin_link"
                                                id="linkedin_link" placeholder="https://linkedin.com/..."
                                                value="{{ old('linkedin_link', $row->linkedin_link) }}">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="youtube_link">YouTube Link</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="youtube_link"
                                                id="youtube_link" placeholder="https://youtube.com/..."
                                                value="{{ old('youtube_link', $row->youtube_link) }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="instagram_link">Instagram Link</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="instagram_link"
                                                id="instagram_link" placeholder="https://www.instagram.com/..."
                                                value="{{ old('instagram_link', $row->instagram_link) }}">
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Footer Text</h5>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="copyright_text">Copyright Text</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="copyright_text"
                                                id="copyright_text"
                                                value="{{ old('copyright_text', $row->copyright_text) }}">
                                            <small class="form-text text-muted">Example: © 2026 Grameen Kalyan. All Rights
                                                Reserved.</small>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-2 control-label" for="tag_line">Tag Line</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" name="tag_line" id="tag_line"
                                                value="{{ old('tag_line', $row->tag_line) }}">
                                            <small class="form-text text-muted">Example: In Healthcare, Right</small>
                                        </div>
                                    </div>

                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File select korle sathe sathe preview dekhano
            document.querySelectorAll('.img-input').forEach(function(input) {
                input.addEventListener('change', function() {
                    var preview = document.querySelector(input.getAttribute('data-preview'));
                    var file = input.files && input.files[0];
                    if (!file || !preview) return;

                    var reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = '';
                    };
                    reader.readAsDataURL(file);
                });
            });
        });
    </script>

@endsection
