@extends('layouts.admin')
@section('content')
    @php
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));
        $requestedActiveTab = old('active_tab', session('active_tab'));
    @endphp
    @include('admin.leadership.styles')
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>Leadership</p>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'bannerSection' ? 'active' : '' }}" data-bs-toggle="tab" href="#bannerSection" role="tab">Leadership Banner 1</a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'leadersSection' ? 'active' : '' }}" data-bs-toggle="tab" href="#leadersSection" role="tab">Leaders 2</a>
                    </div>
                </div>
                <div class="col-md-9">
                    @if (session('success'))
                        <div class="alert alert-success fade show leadership-success-alert" role="alert">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="tab-content">
                        <div class="tab-pane fade {{ $activeTab == 'bannerSection' ? 'show active' : '' }}" id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="{{ route('admin.leadership.banner.store') }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="pages_id" value="{{ $id }}">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="banner-title">Title</label>
                                                    <input type="text" name="title" id="banner-title" class="form-control" value="{{ old('title', $banner->title ?? '') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="banner-button">Button text</label>
                                                    <input type="text" name="button_text" id="banner-button" class="form-control" value="{{ old('button_text', $banner->button_text ?? '') }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="banner-description">Description</label>
                                            <textarea name="description" id="banner-description" class="form-control" rows="3">{{ old('description', $banner->description ?? '') }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="required">Image</label>
                                            <div class="image-box" onclick="document.getElementById('banner-image').click();">
                                                @if (!empty($banner->image))
                                                    <img src="{{ asset($banner->image) }}" id="imagePreview" style="width:100%; display:block;">
                                                @else
                                                    <div class="triangle-placeholder" id="trianglePlaceholder"></div>
                                                    <img id="imagePreview" style="display:none;">
                                                @endif
                                            </div>
                                            <input type="file" name="image" id="banner-image" class="d-none" accept="image/*" onchange="previewImage(this)">
                                        </div>
                                        <div class="form-group">
                                            <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade {{ $activeTab == 'leadersSection' ? 'show active' : '' }}" id="leadersSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Leadership Team</h1>
                                    <hr>
                                    <form method="POST" action="{{ route('admin.leadership.leaders.store') }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="leadersSection">
                                        <input type="hidden" name="pages_id" value="{{ $id }}">
                                        <div class="form-group">
                                            <label for="section-subtitle">Sub title</label>
                                            <input type="text" name="section_subtitle" id="section-subtitle" class="form-control" value="{{ old('section_subtitle', $section->subtitle ?? '') }}">
                                        </div>
                                        <div class="form-group">
                                            <label class="required" for="section-title">Title</label>
                                            <input type="text" name="section_title" id="section-title" class="form-control" value="{{ old('section_title', $section->title ?? '') }}">
                                        </div>
                                        <div class="form-group">
                                            <label class="required" for="section-description">Description</label>
                                            <textarea name="section_description" id="section-description" class="form-control" rows="3">{{ old('section_description', $section->description ?? '') }}</textarea>
                                        </div>
                                        @php
                                            $leaders = $section?->leaders ?? collect();
                                            if (old('active_tab') === 'leadersSection') {
                                                $savedLeaders = $leaders;
                                                $leaders = collect(old('leaders', []))->map(function ($data) use ($savedLeaders) {
                                                    $saved = $savedLeaders->firstWhere('id', $data['id'] ?? null);
                                                    return (object) array_merge($data, ['image' => $saved?->image]);
                                                });
                                            }
                                        @endphp
                                        <div id="leaders-wrapper">
                                            @foreach ($leaders as $index => $leader)
                                                @include('admin.leadership.leader-row', ['leader' => $leader, 'index' => $index])
                                            @endforeach
                                        </div>
                                        <button type="button" id="addLeaderRow" class="btn btn-primary mb-3">+ Add Row</button>
                                        <div class="form-group">
                                            <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button>
                                        </div>
                                    </form>
                                    <template id="leader-row-template">
                                        @include('admin.leadership.leader-row', ['leader' => null, 'index' => '__INDEX__'])
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo])
    @include('admin.leadership.builder-script')
@endsection
