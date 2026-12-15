@extends('layouts.admin')
@section('content')
    @php($activeTab = old('active_tab', session('active_tab', 'bannerSection')))
    @include('admin.blog.partials.assets')
    <div class="card blog-admin" data-cms-builder-enhanced="true">
        <div class="card-header"><div class="blog-header-copy"><p><i class="fi fi-br-edit mr_15_icc"></i>Blog Page</p><small>Listing banner and search settings</small></div><a class="btn btn-secondary" href="{{ route('blog.index', [], false) }}" target="_blank" rel="noopener">View Blog Page</a></div>
        <div class="card-body">
            @if (session('success'))<div class="alert alert-success blog-success-alert" role="alert">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <div class="blog-page-layout">
                <div class="blog-page-nav list-group" role="tablist">
                    <a class="{{ $activeTab === 'bannerSection' ? 'active' : '' }}" data-bs-toggle="tab" href="#bannerSection" role="tab"><span class="blog-step">01</span><span><strong>Banner Section</strong><small>Title, description and image</small></span></a>
                    <a class="{{ $activeTab === 'seoSection' ? 'active' : '' }}" data-bs-toggle="tab" href="#seoSection" role="tab"><span class="blog-step">02</span><span><strong>SEO Setup</strong><small>Search metadata</small></span></a>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade {{ $activeTab === 'bannerSection' ? 'show active' : '' }}" id="bannerSection" role="tabpanel">
                        <section class="blog-panel">
                            <div class="blog-panel-heading"><span class="blog-step">01</span><div><h3>Banner Section</h3><p>The introduction displayed above the blog listing.</p></div></div>
                            <form method="POST" action="{{ route('admin.blog.page.banner.store') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="pages_id" value="{{ $page->id }}">
                                <input type="hidden" name="active_tab" value="bannerSection">
                                <div class="form-group">
                                    <label class="required" for="banner-title">Title</label>
                                    <input name="title" id="banner-title" type="text" class="form-control" required value="{{ old('title', $banner?->title) }}">
                                </div>
                                <div class="form-group">
                                    <label for="banner-description">Description</label>
                                    <textarea name="description" id="banner-description" class="form-control" rows="4">{{ old('description', $banner?->description) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label class="required" for="banner-image">Background Image</label>
                                    @include('admin.blog.partials.image-upload', ['uploadName' => 'image', 'uploadId' => 'banner-image', 'uploadLabel' => 'Background Image', 'uploadImage' => $banner?->image, 'uploadRequired' => !$banner?->image])
                                </div>
                                <div class="blog-actions"><button type="submit" class="btn btn-success min-w-200">{{ trans('global.save') }} Banner</button></div>
                            </form>
                        </section>
                    </div>
                    <div class="tab-pane fade {{ $activeTab === 'seoSection' ? 'show active' : '' }}" id="seoSection" role="tabpanel">
                        <section class="blog-panel">
                            <div class="blog-panel-heading"><span class="blog-step">02</span><div><h3>SEO Setup</h3><p>Search and sharing settings for the blog listing.</p></div></div>
                            <form method="POST" action="{{ route('admin.blog.page.seo.store', $page->id) }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="active_tab" value="seoSection">
                                <input type="hidden" name="existing_seo_image" value="{{ $seo?->image }}">
                                @include('admin.blog.partials.seo-fields', ['seo' => $seo, 'useBlogUploader' => true])
                                <div class="blog-actions"><button type="submit" class="btn btn-success min-w-200">{{ trans('global.save') }} SEO</button></div>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
