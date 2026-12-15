@extends('layouts.admin')
@section('content')
    @php
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));
    @endphp
    <style>
        .image-box {
            width: 180px;
            height: 220px;
            border: 1px dashed #c7c7c7;
            cursor: pointer;
            position: relative;
            background: #fafafa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }

        .triangle-placeholder {
            width: 0;
            height: 0;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-bottom: 40px solid #b5b5b5;
        }

        .image-box img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }

        #aboutMenu {
            position: sticky;
            top: 20px;
            /* distance from top */
        }

        .col-md-3 {
            align-self: flex-start;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                Diagnostics</p>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div id="testingSuccessAlert" class="alert alert-success fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            {{-- <div class="container-fluid"> --}}
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'bannerSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#bannerSection" role="tab">
                            banner
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'heroSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#heroSection" role="tab">
                            diagnostic hero
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'tabsSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#tabsSection" role="tab">
                            tabs section
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'packagesSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#packagesSection" role="tab">
                            health packages
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'quickBookingSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#quickBookingSection" role="tab">
                            quick test booking
                        </a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <!-- ================= Banner Section ================= -->
                        <div class="tab-pane fade {{ $activeTab == 'bannerSection' ? 'show active' : '' }}"
                            id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="{{ route('admin.hospital-testing.banner.store') }}"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="pages_id" value="{{ $id }}">
                                        <input type="hidden" name="banner_id" value="{{ $banner->id ?? '' }}">
                                        @csrf

                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="title">{{ trans('cruds.icu.fields.title') }}</label>
                                                    <input
                                                        class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                                                        type="text" name="title" placeholder="Enter title"
                                                        id="title" value="{{ old('title', $banner->title ?? '') }}">
                                                    @if ($errors->has('title'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('title') }}
                                                        </div>
                                                    @endif
                                                    <span
                                                        class="help-block">{{ trans('cruds.icu.fields.name_helper') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="button_text">{{ trans('cruds.icu.fields.button_text') }}</label>
                                                    <input
                                                        class="form-control {{ $errors->has('button_text') ? 'is-invalid' : '' }}"
                                                        type="text" name="button_text" id="button_text"
                                                        value="{{ old('button_text', $banner->button_text ?? '') }}"
                                                        placeholder="Enter button text">
                                                    @if ($errors->has('button_text'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('button_text') }}
                                                        </div>
                                                    @endif
                                                    <span
                                                        class="help-block">{{ trans('cruds.icu.fields.name_helper') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required" for="description">
                                                        {{ trans('cruds.icu.fields.description') }}
                                                    </label>

                                                    <textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" name="description"
                                                        id="description" rows="2">{{ old('description', $banner->description ?? '') }}</textarea>

                                                    @if ($errors->has('description'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('description') }}
                                                        </div>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required">Image</label>
                                                    <div class="image-box"
                                                        onclick="document.getElementById('image').click();">
                                                        @if (isset($banner) && $banner->image)
                                                            <img src="{{ asset($banner->image) }}" id="imagePreview"
                                                                style="width:100%; display:block;">
                                                        @else
                                                            <div class="triangle-placeholder" id="trianglePlaceholder">
                                                            </div>
                                                            <img id="imagePreview" style="display:none;">
                                                        @endif
                                                    </div>
                                                    <input type="file" name="image" id="image" accept="image/*"
                                                        class="d-none {{ $errors->has('image') ? 'is-invalid' : '' }}"
                                                        onchange="previewImage(this)">

                                                    @if ($errors->has('image'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('image') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <button class=" btn btn-success min-w-200 " type="submit">
                                                {{ trans('global.save') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade {{ old('active_tab') == 'countupSection' ? 'show active' : '' }}"
                            id="countupSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    @include('admin.partials.countup-section', ['formAction' => route('admin.hospital-testing.countup.store')])
                                </div>
                            </div>
                        </div>
                        {{-- Legacy service content form is intentionally inactive. --}}
                        {{--
                        <div class="tab-pane fade {{ old('active_tab') == 'contentSection' ? 'show active' : '' }}"
                            id="contentSection" role="tabpanel">
                            <h1 class="mb-3">Content Section</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.hospital-testing.content.store') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="pages_id" value="{{ $id }}">
                                <input type="hidden" name="content_id" value="{{ $content->id ?? '' }}">
                                <input type="hidden" name="active_tab" value="contentSection">
                                <!-- Title -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Title</label>
                                            <input type="text" name="title"
                                                class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                                                value="{{ old('title', $content->title ?? '') }}"
                                                placeholder="Enter title">

                                            @if ($errors->has('title'))
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('title') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub Title -->
                                <div class="row">
                                    <!-- LEFT -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required" for="description">
                                                {{ trans('cruds.icu.fields.description') }}
                                            </label>

                                            <textarea class="form-control {{ $errors->has('content_description') ? 'is-invalid' : '' }}"
                                                name="content_description" id="content_description" rows="2">{{ old('description', $content->description ?? '') }}</textarea>

                                            @if ($errors->has('content_description'))
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('content_description') }}
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                </div>

                                <!-- Image Upload -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Image</label>

                                            <div class="image-box" onclick="document.getElementById('images').click();">
                                                @if (isset($content) && $content->image)
                                                    <img src="{{ asset($content->image) }}" id="image-Preview"
                                                        style="width:100%; display:block;">
                                                @else
                                                    <div class="triangle-placeholder" id="triangle-Placeholder">
                                                    </div>
                                                    <img id="image-Preview" style="display:none;">
                                                @endif
                                            </div>
                                            <input type="file" name="images" id="images" accept="image/*"
                                                class="d-none {{ $errors->has('images') ? 'is-invalid' : '' }}"
                                                onchange="previewcontentImage(this)">

                                            @if ($errors->has('images'))
                                                <div class="invalid-feedback d-block">
                                                    {{ $errors->first('images') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Dynamic Content Rows -->
                                <div id="content-wrapper">

                                    @php
                                        $oldHeadings = old('heading');
                                        $oldDescriptions = old('sub_description');
                                        $oldIds = old('sub_content_id');
                                        $dbContents =
                                            isset($content) && $content->subContents
                                                ? $content->subContents
                                                : collect();
                                    @endphp

                                    @if (is_array($oldHeadings))
                                        @foreach ($oldHeadings as $index => $value)
                                            <div class="feature-row border p-3 mb-3 position-relative">

                                                <input type="hidden" name="sub_content_id[]"
                                                    value="{{ $oldIds[$index] ?? '' }}">

                                                <div class="form-group">
                                                    <label class="required">Heading</label>
                                                    <input type="text" name="heading[]"
                                                        value="{{ old('heading.' . $index) }}"
                                                        class="form-control {{ $errors->has('heading.' . $index) ? 'is-invalid' : '' }}">

                                                    @if ($errors->has('heading.' . $index))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('heading.' . $index) }}
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="form-group mt-2">
                                                    <label class="required">Description</label>
                                                    <textarea name="sub_description[]" rows="3"
                                                        class="form-control {{ $errors->has('sub_description.' . $index) ? 'is-invalid' : '' }}">{{ old('sub_description.' . $index) }}</textarea>

                                                    @if ($errors->has('sub_description.' . $index))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('sub_description.' . $index) }}
                                                        </div>
                                                    @endif
                                                </div>

                                            </div>
                                        @endforeach
                                    @elseif(isset($content) && $dbContents->count())
                                        @foreach ($dbContents as $sub)
                                            <div class="feature-row border p-3 mb-3">
                                                <input type="hidden" name="sub_content_id[]"
                                                    value="{{ $sub->id }}">

                                                <div class="form-group">
                                                    <label class="required">Heading</label>
                                                    <input type="text" name="heading[]" value="{{ $sub->heading }}"
                                                        class="form-control">
                                                </div>

                                                <div class="form-group mt-2">
                                                    <label class="required">Description</label>
                                                    <textarea name="sub_description[]" rows="3" class="form-control">{{ $sub->description }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="feature-row border p-3 mb-3">
                                            <input type="hidden" name="sub_content_id[]" value="">

                                            <div class="form-group">
                                                <label class="required">Heading</label>
                                                <input type="text" name="heading[]" class="form-control">
                                            </div>

                                            <div class="form-group mt-2">
                                                <label class="required">Description</label>
                                                <textarea name="sub_description[]" rows="3" class="form-control"></textarea>
                                            </div>
                                        </div>
                                    @endif

                                </div>

                                <!-- Add Row Button -->
                                <button type="button" id="addContentRow" class="btn btn-primary mb-3">
                                    + Add Row
                                </button>

                                <!-- Submit -->
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">
                                        Save
                                    </button>
                                </div>

                            </form>

                        </div>
                        --}}

                        <div class="tab-pane fade {{ $activeTab == 'heroSection' ? 'show active' : '' }}"
                            id="heroSection" role="tabpanel">
                            <h1 class="mb-3">Diagnostic Hero</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.hospital-testing.hero.store') }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="heroSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Title</label>
                                        <input type="text" name="title" value="{{ old('title', $hero->title ?? '') }}"
                                            class="form-control @error('title') is-invalid @enderror" placeholder="Enter hero title">
                                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div></div>
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Description</label>
                                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                                            placeholder="Enter hero description">{{ old('description', $hero->description ?? '') }}</textarea>
                                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Primary Button Text</label>
                                        <input type="text" name="primary_button_text" value="{{ old('primary_button_text', $hero->primary_button_text ?? '') }}"
                                            class="form-control @error('primary_button_text') is-invalid @enderror" placeholder="Enter button text">
                                        @error('primary_button_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div></div>
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Primary Button URL</label>
                                        <input type="text" name="primary_button_url" value="{{ old('primary_button_url', $hero->primary_button_url ?? '') }}"
                                            class="form-control @error('primary_button_url') is-invalid @enderror" placeholder="Example: #quick-test-booking">
                                        @error('primary_button_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div></div>
                                </div>
                                <div id="testing-hero-badges-wrapper">
                                    @php
                                        $heroBadges = old('badges', $hero?->badges->map(fn ($badge) => ['id' => $badge->id, 'label' => $badge->label])->values()->all() ?? []);
                                        if (empty($heroBadges)) { $heroBadges = [['id' => '', 'label' => '']]; }
                                    @endphp
                                    @foreach ($heroBadges as $index => $badge)
                                        <div class="testing-hero-badge-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="badges[{{ $index }}][id]" value="{{ $badge['id'] ?? '' }}">
                                            <div class="form-group">
                                                <label class="required">Badge Text</label>
                                                <input type="text" name="badges[{{ $index }}][label]" value="{{ $badge['label'] ?? '' }}"
                                                    class="form-control @error("badges.$index.label") is-invalid @enderror" placeholder="Enter badge text">
                                                @error("badges.$index.label")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm remove-testing-hero-badge">Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="addTestingHeroBadge" class="btn btn-primary mb-3">+ Add Badge</button>
                                <div class="form-group"><button type="submit" class="btn btn-success">Save</button></div>
                            </form>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'tabsSection' ? 'show active' : '' }}"
                            id="tabsSection" role="tabpanel">
                            <h1 class="mb-3">Tabs Section</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.hospital-testing.tabs.store') }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="tabsSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">
                                <div id="testing-tabs-wrapper">
                                    @php
                                        $tabRows = old('tabs', $tabs->map(fn ($tab) => ['id' => $tab->id, 'heading' => $tab->heading, 'content' => $tab->content])->values()->all());
                                        if (empty($tabRows)) { $tabRows = [['id' => '', 'heading' => '', 'content' => '']]; }
                                    @endphp
                                    @foreach ($tabRows as $index => $tab)
                                        <div class="testing-tab-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="tabs[{{ $index }}][id]" value="{{ $tab['id'] ?? '' }}">
                                            <div class="form-group">
                                                <label class="required">Tab Heading</label>
                                                <input type="text" name="tabs[{{ $index }}][heading]" value="{{ $tab['heading'] ?? '' }}"
                                                    class="form-control @error("tabs.$index.heading") is-invalid @enderror" placeholder="Enter tab heading">
                                                @error("tabs.$index.heading")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="form-group mt-2">
                                                <label class="required">Tab Content</label>
                                                <textarea name="tabs[{{ $index }}][content]" rows="8"
                                                    class="form-control testing-tab-editor @error("tabs.$index.content") is-invalid @enderror">{{ $tab['content'] ?? '' }}</textarea>
                                                @error("tabs.$index.content")<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-testing-tab">Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="addTestingTab" class="btn btn-primary mb-3">+ Add Tab</button>
                                <div class="form-group"><button type="submit" class="btn btn-success">Save</button></div>
                            </form>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'packagesSection' ? 'show active' : '' }}"
                            id="packagesSection" role="tabpanel">
                            <h1 class="mb-3">Health Packages</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.hospital-testing.packages.store') }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="packagesSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">
                                <div class="form-group">
                                    <label class="required">Section Title</label>
                                    <input type="text" name="section_title" value="{{ old('section_title', $packageSection->title ?? '') }}"
                                        class="form-control @error('section_title') is-invalid @enderror" placeholder="Enter health packages title">
                                    @error('section_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div id="testing-packages-wrapper">
                                    @php
                                        $packageRows = old('packages', $packages->map(fn ($package) => [
                                            'id' => $package->id,
                                            'title' => $package->title,
                                            'book_button_text' => $package->book_button_text,
                                            'book_button_url' => $package->book_button_url,
                                            'details_button_text' => $package->details_button_text,
                                            'details_button_url' => $package->details_button_url,
                                            'features' => $package->features->map(fn ($feature) => ['id' => $feature->id, 'label' => $feature->label])->values()->all(),
                                        ])->values()->all());
                                        if (empty($packageRows)) {
                                            $packageRows = [[
                                                'id' => '', 'title' => '', 'book_button_text' => '', 'book_button_url' => '',
                                                'details_button_text' => '', 'details_button_url' => '', 'features' => [['id' => '', 'label' => '']],
                                            ]];
                                        }
                                    @endphp
                                    @foreach ($packageRows as $packageIndex => $package)
                                        @php $features = $package['features'] ?? [['id' => '', 'label' => '']]; @endphp
                                        <div class="testing-package-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="packages[{{ $packageIndex }}][id]" value="{{ $package['id'] ?? '' }}">
                                            <div class="form-group">
                                                <label class="required">Package Title</label>
                                                <input type="text" name="packages[{{ $packageIndex }}][title]" value="{{ $package['title'] ?? '' }}"
                                                    class="form-control @error("packages.$packageIndex.title") is-invalid @enderror" placeholder="Enter package title">
                                                @error("packages.$packageIndex.title")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6"><div class="form-group">
                                                    <label class="required">Book Button Text</label>
                                                    <input type="text" name="packages[{{ $packageIndex }}][book_button_text]" value="{{ $package['book_button_text'] ?? '' }}"
                                                        class="form-control @error("packages.$packageIndex.book_button_text") is-invalid @enderror" placeholder="Enter book button text">
                                                    @error("packages.$packageIndex.book_button_text")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                </div></div>
                                                <div class="col-md-6"><div class="form-group">
                                                    <label class="required">Book Button URL</label>
                                                    <input type="text" name="packages[{{ $packageIndex }}][book_button_url]" value="{{ $package['book_button_url'] ?? '' }}"
                                                        class="form-control @error("packages.$packageIndex.book_button_url") is-invalid @enderror" placeholder="Example: #quick-test-booking">
                                                    @error("packages.$packageIndex.book_button_url")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                </div></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6"><div class="form-group">
                                                    <label class="required">Details Button Text</label>
                                                    <input type="text" name="packages[{{ $packageIndex }}][details_button_text]" value="{{ $package['details_button_text'] ?? '' }}"
                                                        class="form-control @error("packages.$packageIndex.details_button_text") is-invalid @enderror" placeholder="Enter details button text">
                                                    @error("packages.$packageIndex.details_button_text")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                </div></div>
                                                <div class="col-md-6"><div class="form-group">
                                                    <label class="required">Details Button URL</label>
                                                    <input type="text" name="packages[{{ $packageIndex }}][details_button_url]" value="{{ $package['details_button_url'] ?? '' }}"
                                                        class="form-control @error("packages.$packageIndex.details_button_url") is-invalid @enderror" placeholder="Enter details button URL">
                                                    @error("packages.$packageIndex.details_button_url")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                </div></div>
                                            </div>
                                            <div class="testing-package-features-wrapper" data-package-index="{{ $packageIndex }}">
                                                @foreach ($features as $featureIndex => $feature)
                                                    <div class="testing-package-feature-row border p-3 mb-2">
                                                        <input type="hidden" name="packages[{{ $packageIndex }}][features][{{ $featureIndex }}][id]" value="{{ $feature['id'] ?? '' }}">
                                                        <div class="form-group">
                                                            <label class="required">Test / Feature</label>
                                                            <input type="text" name="packages[{{ $packageIndex }}][features][{{ $featureIndex }}][label]" value="{{ $feature['label'] ?? '' }}"
                                                                class="form-control @error("packages.$packageIndex.features.$featureIndex.label") is-invalid @enderror" placeholder="Enter test or feature">
                                                            @error("packages.$packageIndex.features.$featureIndex.label")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                        </div>
                                                        <button type="button" class="btn btn-danger btn-sm remove-testing-package-feature">Remove</button>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn-primary btn-sm mt-2 add-testing-package-feature">+ Add Test / Feature</button>
                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-testing-package">Remove Package</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="addTestingPackage" class="btn btn-primary mb-3">+ Add Package</button>
                                <div class="form-group"><button type="submit" class="btn btn-success">Save</button></div>
                            </form>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'quickBookingSection' ? 'show active' : '' }}"
                            id="quickBookingSection" role="tabpanel">
                            <h1 class="mb-3">Quick Test Booking</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.hospital-testing.quick-booking.store') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="active_tab" value="quickBookingSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Left Panel Small Title</label>
                                        <input type="text" name="eyebrow" value="{{ old('eyebrow', $quickBooking->eyebrow ?? '') }}"
                                            class="form-control @error('eyebrow') is-invalid @enderror" placeholder="Enter small title">
                                        @error('eyebrow')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div></div>
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Left Panel Title</label>
                                        <input type="text" name="title" value="{{ old('title', $quickBooking->title ?? '') }}"
                                            class="form-control @error('title') is-invalid @enderror" placeholder="Enter title">
                                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div></div>
                                </div>
                                <div class="form-group">
                                    <label class="required">Left Panel Background Image</label>
                                    <div class="image-box" onclick="document.getElementById('quickBookingImage').click();">
                                        @if (isset($quickBooking) && $quickBooking->image)
                                            <img src="{{ asset($quickBooking->image) }}" id="quickBookingImagePreview" style="width:100%; display:block;">
                                        @else
                                            <div class="triangle-placeholder" id="quickBookingTrianglePlaceholder"></div>
                                            <img id="quickBookingImagePreview" style="display:none;">
                                        @endif
                                    </div>
                                    <input type="file" name="image" id="quickBookingImage" accept="image/*"
                                        class="d-none @error('image') is-invalid @enderror" onchange="previewQuickBookingImage(this)">
                                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group"><button type="submit" class="btn btn-success">Save</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- </div> --}}
    </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    @include('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo])
    <script>
        const testingSuccessAlert = document.getElementById('testingSuccessAlert');
        if (testingSuccessAlert) {
            window.setTimeout(function() {
                testingSuccessAlert.classList.remove('show');
                window.setTimeout(function() { testingSuccessAlert.remove(); }, 150);
            }, 2000);
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('imagePreview');
                    const triangle = document.getElementById('trianglePlaceholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    if (triangle) triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewQuickBookingImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('quickBookingImagePreview');
                    const triangle = document.getElementById('quickBookingTrianglePlaceholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    if (triangle) triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }


        function previewcontentImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('image-Preview');
                    const triangle = document.getElementById('triangle-Placeholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        // Ã¢Å“â€¦ Open file picker (works for dynamic rows)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.image-trigger')) {
                let row = e.target.closest('.feature-row');
                row.querySelector('.image-input').click();
            }
        });

        const addCountupRowButton = document.getElementById('addCountupRow');

        if (addCountupRowButton) {
            addCountupRowButton.addEventListener('click', function() {
                let wrapper = document.getElementById('countup-wrapper');

                let html = `
    <div class="feature-row border p-3 mb-3 countup-row">
        <input type="hidden" name="countup_id[]" value="">
        <div class="form-group">
            <label>Value</label>
            <input type="text" name="countup_value[]" class="form-control" placeholder="Examples: 93, 20M, 8.5X, 100+">
        </div>
        <div class="form-group mt-2">
            <label>Label</label>
            <input type="text" name="countup_label[]" class="form-control" placeholder="Projects Completed.">
        </div>
        <button type="button"
                class="btn btn-danger btn-sm remove-row mt-2">
            Remove
        </button>
    </div>
    `;

                wrapper.insertAdjacentHTML('beforeend', html);
            });
        }

        const heroBadgesWrapper = document.getElementById('testing-hero-badges-wrapper');
        const addTestingHeroBadge = document.getElementById('addTestingHeroBadge');

        if (heroBadgesWrapper && addTestingHeroBadge) {
            addTestingHeroBadge.addEventListener('click', function() {
                const indexes = Array.from(heroBadgesWrapper.querySelectorAll('input[name^="badges["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/badges\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                heroBadgesWrapper.insertAdjacentHTML('beforeend', `
                    <div class="testing-hero-badge-row feature-row border p-3 mb-3">
                        <input type="hidden" name="badges[${index}][id]" value="">
                        <div class="form-group">
                            <label class="required">Badge Text</label>
                            <input type="text" name="badges[${index}][label]" class="form-control" placeholder="Enter badge text">
                        </div>
                        <button type="button" class="btn btn-danger btn-sm remove-testing-hero-badge">Remove</button>
                    </div>`);
            });
        }

        const testingTabsWrapper = document.getElementById('testing-tabs-wrapper');
        const addTestingTab = document.getElementById('addTestingTab');
        const initializeTestingTabEditor = function(textarea) {
            if (!textarea || textarea.dataset.editorInitialized || !window.ClassicEditor) return;

            textarea.dataset.editorInitialized = 'true';
            ClassicEditor.create(textarea).catch(function(error) {
                textarea.dataset.editorInitialized = '';
                console.error(error);
            });
        };

        if (testingTabsWrapper && addTestingTab) {
            testingTabsWrapper.querySelectorAll('.testing-tab-editor').forEach(initializeTestingTabEditor);

            addTestingTab.addEventListener('click', function() {
                const indexes = Array.from(testingTabsWrapper.querySelectorAll('input[name^="tabs["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/tabs\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                testingTabsWrapper.insertAdjacentHTML('beforeend', `
                    <div class="testing-tab-row feature-row border p-3 mb-3">
                        <input type="hidden" name="tabs[${index}][id]" value="">
                        <div class="form-group">
                            <label class="required">Tab Heading</label>
                            <input type="text" name="tabs[${index}][heading]" class="form-control" placeholder="Enter tab heading">
                        </div>
                        <div class="form-group mt-2">
                            <label class="required">Tab Content</label>
                            <textarea name="tabs[${index}][content]" rows="8" class="form-control testing-tab-editor"></textarea>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-testing-tab">Remove</button>
                    </div>`);

                initializeTestingTabEditor(testingTabsWrapper.querySelector(`textarea[name="tabs[${index}][content]"]`));
            });
        }

        const packagesWrapper = document.getElementById('testing-packages-wrapper');
        const addTestingPackage = document.getElementById('addTestingPackage');
        const packageFeatureRowHtml = function(packageIndex, featureIndex) {
            return `<div class="testing-package-feature-row border p-3 mb-2">
                <input type="hidden" name="packages[${packageIndex}][features][${featureIndex}][id]" value="">
                <div class="form-group">
                    <label class="required">Test / Feature</label>
                    <input type="text" name="packages[${packageIndex}][features][${featureIndex}][label]" class="form-control" placeholder="Enter test or feature">
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-testing-package-feature">Remove</button>
            </div>`;
        };
        const packageRowHtml = function(index) {
            return `<div class="testing-package-row feature-row border p-3 mb-3">
                <input type="hidden" name="packages[${index}][id]" value="">
                <div class="form-group"><label class="required">Package Title</label><input type="text" name="packages[${index}][title]" class="form-control" placeholder="Enter package title"></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label class="required">Book Button Text</label><input type="text" name="packages[${index}][book_button_text]" class="form-control" placeholder="Enter book button text"></div></div>
                    <div class="col-md-6"><div class="form-group"><label class="required">Book Button URL</label><input type="text" name="packages[${index}][book_button_url]" class="form-control" placeholder="Example: #quick-test-booking"></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label class="required">Details Button Text</label><input type="text" name="packages[${index}][details_button_text]" class="form-control" placeholder="Enter details button text"></div></div>
                    <div class="col-md-6"><div class="form-group"><label class="required">Details Button URL</label><input type="text" name="packages[${index}][details_button_url]" class="form-control" placeholder="Enter details button URL"></div></div>
                </div>
                <div class="testing-package-features-wrapper" data-package-index="${index}">${packageFeatureRowHtml(index, 0)}</div>
                <button type="button" class="btn btn-primary btn-sm mt-2 add-testing-package-feature">+ Add Test / Feature</button>
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-testing-package">Remove Package</button>
            </div>`;
        };

        if (packagesWrapper && addTestingPackage) {
            addTestingPackage.addEventListener('click', function() {
                const indexes = Array.from(packagesWrapper.querySelectorAll('input[name^="packages["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/packages\[(\d+)\]\[id\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;
                packagesWrapper.insertAdjacentHTML('beforeend', packageRowHtml(index));
            });
        }

        document.addEventListener('click', function(e) {
            const removeHeroBadge = e.target.closest('.remove-testing-hero-badge');
            if (removeHeroBadge) removeHeroBadge.closest('.testing-hero-badge-row').remove();

            const removeTab = e.target.closest('.remove-testing-tab');
            if (removeTab) removeTab.closest('.testing-tab-row').remove();

            const addFeature = e.target.closest('.add-testing-package-feature');
            if (addFeature) {
                const packageRow = addFeature.closest('.testing-package-row');
                const packageIdInput = packageRow.querySelector('input[name^="packages["][name$="[id]"]');
                const packageMatch = packageIdInput.name.match(/packages\[(\d+)\]/);
                const packageIndex = packageMatch ? Number(packageMatch[1]) : 0;
                const wrapper = packageRow.querySelector('.testing-package-features-wrapper');
                const indexes = Array.from(wrapper.querySelectorAll('input[name$="[id]"]')).map(function(input) {
                    const featureMatch = input.name.match(/features\]\[(\d+)\]/);
                    return featureMatch ? Number(featureMatch[1]) : -1;
                });
                const featureIndex = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;
                wrapper.insertAdjacentHTML('beforeend', packageFeatureRowHtml(packageIndex, featureIndex));
            }

            const removeFeature = e.target.closest('.remove-testing-package-feature');
            if (removeFeature) removeFeature.closest('.testing-package-feature-row').remove();

            const removePackage = e.target.closest('.remove-testing-package');
            if (removePackage) removePackage.closest('.testing-package-row').remove();
        });

        const addContentRow = document.getElementById('addContentRow');
        if (addContentRow) addContentRow.addEventListener('click', function() {

            let wrapper = document.getElementById('content-wrapper');

            let html = `
    <div class="feature-row border p-3 mb-3">
        <div class="form-group">
            <label>Heading</label>
            <input type="text" name="heading[]" class="form-control">
        </div>
        <div class="form-group mt-2">
            <label>Description</label>
            <textarea class="form-control" name="sub_description[]" rows="3"></textarea>
        </div>
        <button type="button"
                class="btn btn-danger btn-sm remove-row">
            Remove
        </button>
    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
        });


        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }
        });
    </script>
@endsection

