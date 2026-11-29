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
                                <h3 class="card-title"><i class="fa fa-eye"></i> Health Package Content Details
                                    <span class="pr-2 float-right">
                                        <a class="btn btn-sm btn-light"
                                            href="/admin/health-package-content/{{ $row->id }}/edit">Edit</a>
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ url('/admin/health-package-content') }}">Content List</a>
                                    </span>
                                </h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th style="width:220px">Banner Image</th>
                                        <td>
                                            @if ($row->banner_image)
                                                <img width="200px" src="{{ $row->banner_image }}">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>

                                    <tr class="bg-light">
                                        <th colspan="2">Banner</th>
                                    </tr>
                                    <tr>
                                        <th>Banner Title</th>
                                        <td>{{ $row->banner_title ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Banner Subtitle</th>
                                        <td>{{ $row->banner_subtitle ?: '-' }}</td>
                                    </tr>

                                    <tr class="bg-light">
                                        <th colspan="2">Main Content</th>
                                    </tr>
                                    <tr>
                                        <th>Heading</th>
                                        <td>{{ $row->heading ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Title One</th>
                                        <td>{{ $row->title_one ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Title Two</th>
                                        <td>{{ $row->title_two ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Description</th>
                                        <td>{!! $row->description ? nl2br(e($row->description)) : '<span class="text-muted">-</span>' !!}</td>
                                    </tr>

                                    <tr class="bg-light">
                                        <th colspan="2">Features</th>
                                    </tr>
                                    <tr>
                                        <th>Feature One</th>
                                        <td>{{ $row->feature_one ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Feature Two</th>
                                        <td>{{ $row->feature_two ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Feature Three</th>
                                        <td>{{ $row->feature_three ?: '-' }}</td>
                                    </tr>

                                    <tr class="bg-light">
                                        <th colspan="2">Health Card</th>
                                    </tr>
                                    <tr>
                                        <th>Health Card Title</th>
                                        <td>{{ $row->health_card_title ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Health Card Description</th>
                                        <td>{!! $row->health_card_description
                                            ? nl2br(e($row->health_card_description))
                                            : '<span class="text-muted">-</span>' !!}</td>
                                    </tr>

                                    <tr class="bg-light">
                                        <th colspan="2">Custom Package</th>
                                    </tr>
                                    <tr>
                                        <th>Custom Package Title</th>
                                        <td>{{ $row->custom_package_title ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Custom Package Description</th>
                                        <td>{!! $row->custom_package_description
                                            ? nl2br(e($row->custom_package_description))
                                            : '<span class="text-muted">-</span>' !!}</td>
                                    </tr>
                                    <tr>
                                        <th>Button Text</th>
                                        <td>{{ $row->custom_package_button_text ?: '-' }}</td>
                                    </tr>
                                    <tr class="bg-light">
                                        <th colspan="2">Meta</th>
                                    </tr>
                                    <tr>
                                        <th>Created</th>
                                        <td>{{ optional($row->created_at)->format('d M Y, h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Updated</th>
                                        <td>{{ optional($row->updated_at)->format('d M Y, h:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
