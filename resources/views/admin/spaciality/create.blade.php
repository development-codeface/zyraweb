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

        .spaciality-feature-row {
            border: 1px solid #d9d9d9;
            border-radius: 8px;
            background: #fbfbfb;
        }

        .spaciality-feature-row .image-box {
            width: 100%;
            max-width: 220px;
            height: 200px;
        }

        .spaciality-client-row {
            border: 1px solid #d9d9d9;
            border-radius: 8px;
            background: #fbfbfb;
        }

        .spaciality-client-row .image-box {
            width: 100%;
            max-width: 220px;
            height: 180px;
        }

        .section-title {
            margin-bottom: 0.35rem;
        }

        .section-copy {
            margin-bottom: 1.5rem;
            color: #6c757d;
        }
    </style>
    <div class="card">
        @if (!empty($department))
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                 Editing speciality CMS for {{ $department->name }} </p>
        </div>
        @endif

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show spaciality-success-alert" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif


            {{-- <div class="container-fluid"> --}}
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">

                        <a class="list-group-item list-group-item-action {{ $activeTab == 'bannerSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#bannerSection" role="tab">
                            Specialities banner
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'productSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#productSection" role="tab">
                            Specialities Tabs Section
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'featureSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#featureSection" role="tab">
                            Specialities Feature
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'teamSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#teamSection" role="tab">
                            Specialities Team Section
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'contentSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#contentSection" role="tab">
                            Specialities content
                        </a>

                        <a class="list-group-item list-group-item-action {{ $activeTab == 'blogSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#blogSection" role="tab">
                            Specialities Blog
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
                                    <form method="POST" action="{{ route('admin.Specialities.store') }}"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="pages_id" value="{{ old('pages_id', $pageId) }}">
                                        <input type="hidden" name="department_id"
                                            value="{{ old('department_id', $departmentId ?? '') }}">
                                        <input type="hidden" name="banner_id" value="{{ $banner->id ?? '' }}">
                                        @csrf

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="title">{{ trans('cruds.spaciality.fields.title') }}</label>
                                                    <input
                                                        class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                                                        type="text" name="title" id="title"
                                                        value="{{ old('title', $banner->title ?? '') }}"
                                                        placeholder="Enter title">
                                                    @if ($errors->has('title'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('title') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required" for="banner_description">
                                                        {{ trans('cruds.spaciality.fields.description') }}
                                                    </label>
                                                    <textarea class="form-control {{ $errors->has('banner_description') ? 'is-invalid' : '' }}" name="banner_description"
                                                        id="banner_description" rows="3" placeholder="Enter description">{{ old('banner_description', $banner->description ?? '') }}</textarea>
                                                    @if ($errors->has('banner_description'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('banner_description') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="contact_button_text">{{ trans('cruds.spaciality.fields.contact_button_text') }}</label>
                                                    <input
                                                        class="form-control {{ $errors->has('contact_button_text') ? 'is-invalid' : '' }}"
                                                        type="text" name="contact_button_text" id="contact_button_text"
                                                        value="{{ old('contact_button_text', $banner->contact_button_text ?? '') }}"
                                                        placeholder="Enter contact button text">
                                                    @if ($errors->has('contact_button_text'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('contact_button_text') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label
                                                        for="contact_button_url">{{ trans('cruds.spaciality.fields.contact_button_url') }}</label>
                                                    <input
                                                        class="form-control {{ $errors->has('contact_button_url') ? 'is-invalid' : '' }}"
                                                        type="text" name="contact_button_url" id="contact_button_url"
                                                        value="{{ old('contact_button_url', $banner->contact_button_url ?? 'tel:+91234524678') }}"
                                                        placeholder="Example: tel:+91234524678 or /contact">
                                                    @if ($errors->has('contact_button_url'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('contact_button_url') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="primary_button_text">Call Us Button Text</label>
                                                    <input
                                                        class="form-control {{ $errors->has('primary_button_text') ? 'is-invalid' : '' }}"
                                                        type="text" name="primary_button_text" id="primary_button_text"
                                                        value="{{ old('primary_button_text', $banner->primary_button_text ?? 'Call us') }}"
                                                        placeholder="Enter Call us button text">
                                                    @if ($errors->has('primary_button_text'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('primary_button_text') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="primary_button_url">Call Us Button URL</label>
                                                    <input
                                                        class="form-control {{ $errors->has('primary_button_url') ? 'is-invalid' : '' }}"
                                                        type="text" name="primary_button_url" id="primary_button_url"
                                                        value="{{ old('primary_button_url', $banner->primary_button_url ?? 'tel:+91234524678') }}"
                                                        placeholder="Example: tel:+91234524678 or /contact">
                                                    @if ($errors->has('primary_button_url'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('primary_button_url') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required">Banner Background Image</label>
                                                    <div class="image-box text-center p-3 border" style="cursor:pointer;"
                                                        onclick="document.getElementById('bannerImageInput').click();">
                                                        <div id="bannerImagePlaceholder"
                                                            style="{{ !empty($banner->image) ? 'display:none;' : '' }}">
                                                            <i class="fas fa-image fa-3x text-muted"></i>
                                                            <p class="text-muted">Click to upload image</p>
                                                        </div>
                                                        <img src="{{ !empty($banner->image) ? asset($banner->image) : '' }}"
                                                            id="bannerImagePreview"
                                                            style="display:{{ !empty($banner->image) ? 'block' : 'none' }}; max-width:100%;">
                                                    </div>
                                                    <input type="file" name="image" id="bannerImageInput"
                                                        class="d-none {{ $errors->has('image') ? 'is-invalid' : '' }}"
                                                        accept="image/*" onchange="previewBannerImage(this)">
                                                    @if ($errors->has('image'))
                                                        <div class="invalid-feedback d-block">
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
                        <div class="tab-pane fade {{ $activeTab == 'contentSection' ? 'show active' : '' }}"
                            id="contentSection" role="tabpanel">

                            <form method="POST" action="{{ route('admin.Specialities.content.store') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="active_tab" value="contentSection">
                                <input type="hidden" name="pages_id" value="{{ old('pages_id', $pageId) }}">
                                <input type="hidden" name="department_id"
                                    value="{{ old('department_id', $departmentId ?? '') }}">
                                <input type="hidden" name="content_id" value="{{ $content->id ?? '' }}">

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
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Sub Title</label>
                                            <input type="text" name="sub_title"
                                                class="form-control {{ $errors->has('sub_title') ? 'is-invalid' : '' }}"
                                                value="{{ old('sub_title', $content->sub_title ?? '') }}"
                                                placeholder="Enter sub title">

                                            @if ($errors->has('sub_title'))
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('sub_title') }}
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

                                            <div class="image-box text-center p-3 border" style="cursor:pointer;"
                                                onclick="document.getElementById('contentImageInput').click();">
                                                <div id="contentImagePlaceholder"
                                                    style="{{ !empty($content->image) ? 'display:none;' : '' }}">
                                                    <i class="fas fa-image fa-3x text-muted"></i>
                                                    <p class="text-muted">Click to upload image</p>
                                                </div>
                                                <img src="{{ !empty($content->image) ? asset($content->image) : '' }}"
                                                    id="contentImagePreview"
                                                    style="display:{{ !empty($content->image) ? 'block' : 'none' }}; max-width:100%;">
                                            </div>

                                            <input type="file" name="images" id="contentImageInput"
                                                class="d-none {{ $errors->has('images') ? 'is-invalid' : '' }}"
                                                accept="image/*" onchange="previewContentImage(this)">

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
                                        $oldDescriptions = old('description');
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
                                                    <textarea name="description[]" rows="3"
                                                        class="form-control {{ $errors->has('description.' . $index) ? 'is-invalid' : '' }}">{{ old('description.' . $index) }}</textarea>

                                                    @if ($errors->has('description.' . $index))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('description.' . $index) }}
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
                                                    <textarea name="description[]" rows="3" class="form-control">{{ $sub->description }}</textarea>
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
                                                <textarea name="description[]" rows="3" class="form-control"></textarea>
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
                        @include('admin.spaciality.partials.blog-section-form')
                        @include('admin.spaciality.partials.product-section-form')
                        <div class="tab-pane fade {{ $activeTab == 'teamSection' ? 'show active' : '' }}"
                            id="teamSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="section-title">Team Section</h1>
                                    <p class="section-copy">These details are shown above the department-filtered doctors.</p>

                                    <form method="POST" action="{{ route('admin.Specialities.team-section.store') }}">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="teamSection">
                                        <input type="hidden" name="department_id"
                                            value="{{ old('department_id', $departmentId ?? '') }}">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="team_sub_title">Sub Title</label>
                                                    <input type="text" name="team_sub_title" id="team_sub_title"
                                                        class="form-control {{ $errors->has('team_sub_title') ? 'is-invalid' : '' }}"
                                                        value="{{ old('team_sub_title', $teamSection->sub_title ?? 'Meet our doctors') }}"
                                                        placeholder="Enter sub title">
                                                    @if ($errors->has('team_sub_title'))
                                                        <div class="invalid-feedback">{{ $errors->first('team_sub_title') }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="team_title">Title</label>
                                                    <input type="text" name="team_title" id="team_title"
                                                        class="form-control {{ $errors->has('team_title') ? 'is-invalid' : '' }}"
                                                        value="{{ old('team_title', $teamSection->title ?? 'Doctors for') }}"
                                                        placeholder="Enter title">
                                                    @if ($errors->has('team_title'))
                                                        <div class="invalid-feedback">{{ $errors->first('team_title') }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required" for="team_description">Description</label>
                                                    <textarea name="team_description" id="team_description" rows="3"
                                                        class="form-control {{ $errors->has('team_description') ? 'is-invalid' : '' }}"
                                                        placeholder="Enter description">{{ old('team_description', $teamSection->description ?? 'Find specialists connected with this department and move quickly from selection to appointment.') }}</textarea>
                                                    @if ($errors->has('team_description'))
                                                        <div class="invalid-feedback">{{ $errors->first('team_description') }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success min-w-200">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade {{ $activeTab == 'featureSection' ? 'show active' : '' }}"
                            id="featureSection" role="tabpanel">

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="section-title">Core Values</h1>
                                    <p class="section-copy">This matches the Home core values form with repeatable icon,
                                        name, and description rows.</p>

                                    <form method="POST" action="{{ route('admin.Specialities.feature.store') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="featureSection">
                                        <input type="hidden" name="pages_id" value="{{ old('pages_id', $pageId) }}">
                                        <input type="hidden" name="department_id"
                                            value="{{ old('department_id', $departmentId ?? '') }}">
                                        <input type="hidden" name="feature_id" value="{{ $feature->id ?? '' }}">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required">Title</label>
                                                    <input type="text" name="feature_title"
                                                        value="{{ old('feature_title', $feature->title ?? '') }}"
                                                        class="form-control {{ $errors->has('feature_title') ? 'is-invalid' : '' }}"
                                                        placeholder="Enter title">
                                                    @if ($errors->has('feature_title'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('feature_title') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required">Sub Title</label>
                                                    <textarea name="feature_sub_title" id="feature_sub_title_editor"
                                                        class="form-control {{ $errors->has('feature_sub_title') ? 'is-invalid' : '' }}"
                                                        rows="5" placeholder="Enter sub title">{{ old('feature_sub_title', $feature->sub_title ?? '') }}</textarea>
                                                    @if ($errors->has('feature_sub_title'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('feature_sub_title') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div id="spaciality-feature-wrapper">
                                            @php
                                                $oldNames = old('names', []);
                                                $oldContentIds = old('content_id', []);
                                                $oldDescriptions = old('feature_description', []);
                                                $oldFeatureIcons = old('feature_icon', []);

                                                if (is_array($oldNames) && count($oldNames)) {
                                                    $featureRows = collect($oldNames)->map(function (
                                                        $name,
                                                        $index,
                                                    ) use ($oldFeatureIcons, $oldContentIds, $oldDescriptions) {
                                                        return (object) [
                                                            'id' => $oldContentIds[$index] ?? null,
                                                            'icon' => $oldFeatureIcons[$index] ?? '',
                                                            'name' => $name ?? '',
                                                            'description' => $oldDescriptions[$index] ?? '',
                                                        ];
                                                    });
                                                } else {
                                                    $featureRows =
                                                        isset($feature) && $feature->featureContents->count()
                                                            ? $feature->featureContents
                                                            : collect([
                                                                (object) [
                                                                    'id' => null,
                                                                    'icon' => '',
                                                                    'name' => '',
                                                                    'description' => '',
                                                                ],
                                                            ]);
                                                }
                                            @endphp

                                            @foreach ($featureRows as $index => $row)
                                                <div class="spaciality-feature-row p-3 mb-3">
                                                    <input type="hidden" name="content_id[]"
                                                        value="{{ $row->id ?? '' }}">

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="required">Icon Class</label>
                                                                @php
                                                                    $featureIconValue = $row->icon ?? '';
                                                                    if (str_contains($featureIconValue, 'images/spaciality/feature-icons/')) {
                                                                        $featureIconValue = match ($row->name ?? '') {
                                                                            'Innovative Solutions' => 'tji-innovative',
                                                                            'Award-Winning Expertise' => 'tji-award',
                                                                            default => 'tji-support',
                                                                        };
                                                                    }
                                                                @endphp
                                                                <input type="text" name="feature_icon[]"
                                                                    value="{{ $featureIconValue }}"
                                                                    class="form-control {{ $errors->has('feature_icon.' . $index) ? 'is-invalid' : '' }}"
                                                                    placeholder="Example: tji-support">
                                                                @if ($errors->has('feature_icon.' . $index))
                                                                    <div class="invalid-feedback d-block">
                                                                        {{ $errors->first('feature_icon.' . $index) }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="required">Name</label>
                                                                <input type="text" name="names[]"
                                                                    value="{{ $row->name ?? '' }}"
                                                                    class="form-control {{ $errors->has('names.' . $index) ? 'is-invalid' : '' }}">
                                                                @if ($errors->has('names.' . $index))
                                                                    <div class="invalid-feedback">
                                                                        {{ $errors->first('names.' . $index) }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mt-2">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Description</label>
                                                                <textarea name="feature_description[]"
                                                                    class="form-control {{ $errors->has('feature_description.' . $index) ? 'is-invalid' : '' }}" rows="2">{{ $row->description ?? '' }}</textarea>
                                                                @if ($errors->has('feature_description.' . $index))
                                                                    <div class="invalid-feedback">
                                                                        {{ $errors->first('feature_description.' . $index) }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button type="button"
                                                        class="btn btn-danger btn-sm spaciality-feature-remove-row">
                                                        Remove
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" id="addSpacialityFeatureRow" class="btn btn-primary mb-3">
                                            + Add Row
                                        </button>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success min-w-200">
                                                Save
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- </div> --}}
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="{{ asset('js/speciality-editor.js') }}" defer></script>
    <script>
        const specialitySuccessAlert = document.querySelector('.spaciality-success-alert');

        if (specialitySuccessAlert) {
            window.setTimeout(function() {
                specialitySuccessAlert.classList.remove('show');

                window.setTimeout(function() {
                    specialitySuccessAlert.remove();
                }, 150);
            }, 2000);
        }

        const editorElement = document.querySelector('#feature_sub_title_editor');

        if (typeof ClassicEditor !== 'undefined' && editorElement) {
            ClassicEditor
                .create(editorElement)
                .catch(error => {
                    console.error(error);
                });
        }

        function previewScopedImage(input, previewId, placeholderId) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);

                if (img) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                }

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }

        function previewContentImage(input) {
            previewScopedImage(input, 'contentImagePreview', 'contentImagePlaceholder');
        }

        function previewBannerImage(input) {
            previewScopedImage(input, 'bannerImagePreview', 'bannerImagePlaceholder');
        }

        function previewSpacialityFeatureImage(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function(event) {
                const row = input.closest('.spaciality-feature-row');

                if (!row) {
                    return;
                }

                const preview = row.querySelector('.image-preview');
                const placeholder = row.querySelector('.triangle-placeholder');

                if (preview) {
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                }

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }


        document.getElementById('addContentRow').addEventListener('click', function() {

            let wrapper = document.getElementById('content-wrapper');

            let html = `
    <div class="feature-row border p-3 mb-3">
        <div class="form-group">
            <label>Heading</label>
            <input type="text" name="heading[]" class="form-control">
        </div>
        <div class="form-group mt-2">
            <label>Description</label>
            <textarea class="form-control" name="description[]" rows="3"></textarea>
        </div>
        <button type="button"
                class="btn btn-danger btn-sm remove-row">
            Remove
        </button>
    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
        });
        // ÃƒÂ¢Ã…â€œÃ¢â‚¬Â¦ Open file picker (works for dynamic rows)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.image-trigger')) {
                let row = e.target.closest('.feature-row');
                row.querySelector('.image-input').click();
            }
        });


        document.getElementById('addSpacialityFeatureRow').addEventListener('click', function() {
            let wrapper = document.getElementById('spaciality-feature-wrapper');

            let html = `
    <div class="spaciality-feature-row p-3 mb-3">
        <input type="hidden" name="content_id[]" value="">

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="required">Icon Class</label>
                    <input type="text" name="feature_icon[]" class="form-control"
                        placeholder="Example: tji-support">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label class="required">Name</label>
                    <input type="text" name="names[]" class="form-control">
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="feature_description[]" rows="2" class="form-control"></textarea>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-danger btn-sm spaciality-feature-remove-row">
            Remove
        </button>
    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
        });


        document.addEventListener('click', function(e) {
            if (e.target.closest('.spaciality-feature-image-trigger')) {
                let row = e.target.closest('.spaciality-feature-row');
                let input = row ? row.querySelector('.spaciality-feature-image-input') : null;

                if (input) {
                    input.click();
                }

                return;
            }

            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }

            if (e.target.classList.contains('spaciality-feature-remove-row')) {
                e.target.closest('.spaciality-feature-row').remove();
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('spaciality-feature-image-input')) {
                previewSpacialityFeatureImage(e.target);
            }
        });
    </script>
@endsection





