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
            overflow: hidden;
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

        #icuMenu {
            position: sticky;
            top: 20px;
        }

        .feature-row {
            border: 1px solid #d9d9d9;
            border-radius: 8px;
            background: #fbfbfb;
        }

        .feature-row .image-box {
            width: 100%;
            max-width: 220px;
            height: 200px;
        }

        .icu-tab-pane .section-title {
            margin-bottom: 0.35rem;
        }

        .icu-tab-pane .section-copy {
            margin-bottom: 1.5rem;
            color: #6c757d;
        }
    </style>

    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i> ICU</p>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div id="icuSuccessAlert" class="alert alert-success fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">
                <div class="col-md-3">
                    <div class="list-group" id="icuMenu" role="tablist">
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'bannerSection' ? 'active' : '' }}"
                            href="#bannerSection" role="tab">
                            ICU Banner
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'countupSection' ? 'active' : '' }}"
                            href="#countupSection" role="tab">
                            Countup Section
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'tabsSection' ? 'active' : '' }}"
                            href="#tabsSection" role="tab">
                            Tabs Section
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'accreditationsSection' ? 'active' : '' }}"
                            href="#accreditationsSection" role="tab">
                            Accreditations
                        </a>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="tab-content" id="icuTabContent">
                        <div class="tab-pane fade icu-tab-pane {{ $activeTab == 'bannerSection' ? 'show active' : '' }}"
                            id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="section-title">Banner Section</h1>
                                    <p class="section-copy">Update the ICU page hero title, short copy, button text, and banner image.</p>

                                    <form method="POST" action="{{ route('admin.icu.store') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="pages_id" value="{{ $id }}">
                                        <input type="hidden" name="banner_id" value="{{ $banner->id ?? '' }}">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="title">{{ trans('cruds.icu.fields.title') }}</label>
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
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="description">{{ trans('cruds.icu.fields.description') }}</label>
                                                    <textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" name="description"
                                                        id="description" rows="3">{{ old('description', $banner->description ?? '') }}</textarea>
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
                                                                style="display:block;">
                                                        @else
                                                            <div class="triangle-placeholder" id="trianglePlaceholder"></div>
                                                            <img id="imagePreview" style="display:none;">
                                                        @endif
                                                    </div>

                                                    <input type="file" name="image" id="image" accept="image/*"
                                                        class="d-none {{ $errors->has('image') ? 'is-invalid' : '' }}"
                                                        onchange="previewImage(this)">

                                                    @if ($errors->has('image'))
                                                        <div class="invalid-feedback d-block">
                                                            {{ $errors->first('image') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <button class="btn btn-success min-w-200" type="submit">
                                                {{ trans('global.save') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade icu-tab-pane {{ $activeTab == 'countupSection' ? 'show active' : '' }}"
                            id="countupSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    @include('admin.partials.countup-section', ['formAction' => route('admin.icu.store')])
                                </div>
                            </div>
                        </div>

                        {{-- Legacy Core Values form is intentionally inactive. --}}
                        {{--
                        <div class="tab-pane fade icu-tab-pane {{ old('active_tab') == 'featureSection' ? 'show active' : '' }}"
                            id="featureSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="section-title">Core Values</h1>
                                    <p class="section-copy">This matches the About page feature form with repeatable icon, name, and description rows.</p>

                                    <form method="POST" action="{{ route('admin.icu.store') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="featureSection">
                                        <input type="hidden" name="pages_id" value="{{ $id }}">
                                        <input type="hidden" name="feature_id" value="{{ $feature->id ?? '' }}">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="feature_title">{{ trans('cruds.feature.fields.title') }}</label>
                                                    <input
                                                        class="form-control {{ $errors->has('feature_title') ? 'is-invalid' : '' }}"
                                                        type="text" name="feature_title" id="feature_title"
                                                        value="{{ old('feature_title', $feature->title ?? '') }}"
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
                                                    <label class="required"
                                                        for="feature_sub_title">{{ trans('cruds.feature.fields.sub_title') }}</label>
                                                    <input
                                                        class="form-control {{ $errors->has('feature_sub_title') ? 'is-invalid' : '' }}"
                                                        type="text" name="feature_sub_title" id="feature_sub_title"
                                                        value="{{ old('feature_sub_title', $feature->sub_title ?? '') }}"
                                                        placeholder="Enter sub title">
                                                    @if ($errors->has('feature_sub_title'))
                                                        <div class="invalid-feedback">
                                                            {{ $errors->first('feature_sub_title') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div id="feature-wrapper">
                                            @php
                                                if (old('name')) {
                                                    $existingIcons = old('existing_feature_icon', []);
                                                    $rows = collect(old('name'))->map(function ($name, $index) use ($existingIcons) {
                                                        return (object) [
                                                            'id' => old('content_id')[$index] ?? null,
                                                            'icon' => $existingIcons[$index] ?? '',
                                                            'name' => $name ?? '',
                                                            'description' => old('feature_description')[$index] ?? '',
                                                        ];
                                                    });
                                                } else {
                                                    $rows =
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

                                            @foreach ($rows as $index => $row)
                                                <div class="feature-row p-3 mb-3">
                                                    <input type="hidden" name="content_id[]"
                                                        value="{{ $row->id ?? ''}}">
                                                    <input type="hidden" name="existing_feature_icon[]"
                                                        value="{{ $row->icon ?? ''}}">

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="required">Icon</label>
                                                                <div class="image-box image-trigger">
                                                                    @if (!empty($row->icon))
                                                                        <img src="{{ asset($row->icon) }}"
                                                                            class="image-preview"
                                                                            style="display:block;">
                                                                    @else
                                                                        <div class="triangle-placeholder"></div>
                                                                        <img class="image-preview"
                                                                            style="display:none;">
                                                                    @endif
                                                                </div>

                                                                <input type="file" name="feature_icon[]"
                                                                    accept="image/*"
                                                                    class="d-none image-input {{ $errors->has('feature_icon.' . $index) ? 'is-invalid' : '' }}">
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
                                                                <input type="text" name="name[]"
                                                                    value="{{ $row->name ?? ''}}"
                                                                    class="form-control {{ $errors->has('name.' . $index) ? 'is-invalid' : '' }}">
                                                                @if ($errors->has('name.' . $index))
                                                                    <div class="invalid-feedback">
                                                                        {{ $errors->first('name.' . $index) }}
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
                                                                    class="form-control {{ $errors->has('feature_description.' . $index) ? 'is-invalid' : '' }}"
                                                                    rows="2">{{ $row->description ?? '' }}</textarea>
                                                                @if ($errors->has('feature_description.' . $index))
                                                                    <div class="invalid-feedback">
                                                                        {{ $errors->first('feature_description.' . $index) }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button type="button" class="btn btn-danger btn-sm remove-row">
                                                        Remove
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" id="addRow" class="btn btn-primary mb-3">
                                            + Add Row
                                        </button>

                                        <div class="form-group">
                                            <button class="btn btn-success min-w-200" type="submit">
                                                {{ trans('global.save') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        --}}

                        <div class="tab-pane fade icu-tab-pane {{ $activeTab == 'tabsSection' ? 'show active' : '' }}"
                            id="tabsSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="section-title">Tabs Section</h1>
                                    <p class="section-copy">Manage the ICU department tabs displayed on the frontend.</p>

                                    <form method="POST" action="{{ route('admin.icu.tabs.store') }}">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="tabsSection">
                                        <input type="hidden" name="pages_id" value="{{ $id }}">

                                        <div id="icu-tabs-wrapper">
                                            @php
                                                $tabRows = old(
                                                    'tabs',
                                                    $tabs->map(fn ($tab) => [
                                                        'id' => $tab->id,
                                                        'heading' => $tab->heading,
                                                        'bed_count' => $tab->bed_count,
                                                        'content' => $tab->content,
                                                    ])->values()->all(),
                                                );

                                                if (empty($tabRows)) {
                                                    $tabRows = [['id' => '', 'heading' => '', 'bed_count' => '', 'content' => '']];
                                                }
                                            @endphp

                                            @foreach ($tabRows as $index => $tab)
                                                <div class="icu-tab-row feature-row border p-3 mb-3">
                                                    <input type="hidden" name="tabs[{{ $index }}][id]" value="{{ $tab['id'] ?? '' }}">

                                                    <div class="form-group">
                                                        <label class="required">Tab Heading</label>
                                                        <input type="text" name="tabs[{{ $index }}][heading]"
                                                            value="{{ $tab['heading'] ?? '' }}"
                                                            class="form-control @error("tabs.$index.heading") is-invalid @enderror"
                                                            placeholder="Enter tab heading">
                                                        @error("tabs.$index.heading")
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group mt-2">
                                                        <label>Bed Count</label>
                                                        <input type="text" name="tabs[{{ $index }}][bed_count]"
                                                            value="{{ $tab['bed_count'] ?? '' }}"
                                                            class="form-control @error("tabs.$index.bed_count") is-invalid @enderror"
                                                            placeholder="Example: 30 BEDS">
                                                        @error("tabs.$index.bed_count")
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group mt-2">
                                                        <label class="required">Tab Content</label>
                                                        <textarea name="tabs[{{ $index }}][content]" rows="8"
                                                            class="form-control icu-tab-editor @error("tabs.$index.content") is-invalid @enderror">{{ $tab['content'] ?? '' }}</textarea>
                                                        @error("tabs.$index.content")
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-icu-tab">Remove</button>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" id="addIcuTab" class="btn btn-primary mb-3">+ Add Tab</button>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade icu-tab-pane {{ $activeTab == 'accreditationsSection' ? 'show active' : '' }}"
                            id="accreditationsSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="section-title">Accreditations &amp; Certifications</h1>
                                    <p class="section-copy">Manage the accreditation heading, description, cards, icons, and card colors.</p>

                                    <form method="POST" action="{{ route('admin.icu.accreditations.store') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="accreditationsSection">
                                        <input type="hidden" name="pages_id" value="{{ $id }}">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="accreditation_title">Title</label>
                                                    <input type="text" name="title" id="accreditation_title"
                                                        value="{{ old('title', $accreditation->title ?? '') }}"
                                                        class="form-control @error('title') is-invalid @enderror"
                                                        placeholder="Enter accreditation title">
                                                    @error('title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="accreditation_description">Description</label>
                                                    <textarea name="description" id="accreditation_description" rows="3"
                                                        class="form-control @error('description') is-invalid @enderror"
                                                        placeholder="Enter accreditation description">{{ old('description', $accreditation->description ?? '') }}</textarea>
                                                    @error('description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div id="accreditation-wrapper">
                                            @php
                                                $accreditationRows = old(
                                                    'items',
                                                    $accreditation?->items->map(fn ($item) => [
                                                        'id' => $item->id,
                                                        'icon' => $item->icon,
                                                        'title' => $item->title,
                                                        'description' => $item->description,
                                                        'card_theme' => $item->card_theme,
                                                    ])->values()->all() ?? [],
                                                );

                                                if (empty($accreditationRows)) {
                                                    $accreditationRows = [[
                                                        'id' => '',
                                                        'icon' => '',
                                                        'title' => '',
                                                        'description' => '',
                                                        'card_theme' => 'teal-card',
                                                    ]];
                                                }
                                            @endphp

                                            @foreach ($accreditationRows as $index => $item)
                                                <div class="accreditation-row feature-row p-3 mb-3">
                                                    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item['id'] ?? '' }}">

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="required">Icon</label>
                                                                <div class="image-box image-trigger">
                                                                    @if (!empty($item['icon']))
                                                                        <img src="{{ asset($item['icon']) }}" class="image-preview" style="display:block;">
                                                                    @else
                                                                        <div class="triangle-placeholder"></div>
                                                                        <img class="image-preview" style="display:none;">
                                                                    @endif
                                                                </div>
                                                                <input type="file" name="items[{{ $index }}][icon]" accept="image/jpeg,image/png,image/webp"
                                                                    class="d-none image-input @error("items.$index.icon") is-invalid @enderror">
                                                                @error("items.$index.icon")
                                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="required">Card Title</label>
                                                                <input type="text" name="items[{{ $index }}][title]"
                                                                    value="{{ $item['title'] ?? '' }}"
                                                                    class="form-control @error("items.$index.title") is-invalid @enderror"
                                                                    placeholder="Enter card title">
                                                                @error("items.$index.title")
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>

                                                            <div class="form-group mt-2">
                                                                <label class="required">Card Color</label>
                                                                <select name="items[{{ $index }}][card_theme]"
                                                                    class="form-control @error("items.$index.card_theme") is-invalid @enderror">
                                                                    <option value="teal-card" {{ ($item['card_theme'] ?? '') === 'teal-card' ? 'selected' : '' }}>Teal</option>
                                                                    <option value="navy-card" {{ ($item['card_theme'] ?? '') === 'navy-card' ? 'selected' : '' }}>Navy</option>
                                                                </select>
                                                                @error("items.$index.card_theme")
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group mt-2">
                                                        <label class="required">Description</label>
                                                        <textarea name="items[{{ $index }}][description]" rows="3"
                                                            class="form-control @error("items.$index.description") is-invalid @enderror"
                                                            placeholder="Enter card description">{{ $item['description'] ?? '' }}</textarea>
                                                        @error("items.$index.description")
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-accreditation-row">Remove</button>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" id="addAccreditationRow" class="btn btn-primary mb-3">+ Add Card</button>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success min-w-200">{{ trans('global.save') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo])
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        const icuSuccessAlert = document.getElementById('icuSuccessAlert');

        if (icuSuccessAlert) {
            window.setTimeout(function() {
                icuSuccessAlert.classList.remove('show');
                window.setTimeout(function() {
                    icuSuccessAlert.remove();
                }, 150);
            }, 2000);
        }

        function previewImage(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function(event) {
                const image = document.getElementById('imagePreview');
                const triangle = document.getElementById('trianglePlaceholder');

                if (image) {
                    image.src = event.target.result;
                    image.style.display = 'block';
                }

                if (triangle) {
                    triangle.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }

        function previewDynamicRowImage(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const row = input.closest('.feature-row');
            const preview = row ? row.querySelector('.image-preview') : null;
            const placeholder = row ? row.querySelector('.triangle-placeholder') : null;

            if (!preview) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function(event) {
                preview.src = event.target.result;
                preview.style.display = 'block';

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }

        function bindAddRow(buttonId, wrapperId, html) {
            const button = document.getElementById(buttonId);
            const wrapper = document.getElementById(wrapperId);

            if (!button || !wrapper) {
                return;
            }

            button.addEventListener('click', function() {
                wrapper.insertAdjacentHTML('beforeend', html);
            });
        }

        function initIcuTabs() {
            const menu = document.getElementById('icuMenu');
            const content = document.getElementById('icuTabContent');

            if (!menu || !content) {
                return;
            }

            const links = Array.from(menu.querySelectorAll('a[href^="#"]'));
            const panes = Array.from(content.querySelectorAll('.tab-pane'));
            const activeTabInputs = Array.from(document.querySelectorAll('input[name="active_tab"]'));
            const storageKey = 'icuCmsActiveTab';

            const setTabState = function(tabKey, persistState = true) {
                const pane = document.getElementById(tabKey);
                const link = menu.querySelector(`a[href="#${tabKey}"]`);

                if (!pane || !link) {
                    return;
                }

                links.forEach(function(item) {
                    item.classList.toggle('active', item === link);
                });

                panes.forEach(function(item) {
                    const isActive = item === pane;
                    item.classList.toggle('show', isActive);
                    item.classList.toggle('active', isActive);
                });

                activeTabInputs.forEach(function(input) {
                    input.value = tabKey;
                });

                if (!persistState) {
                    return;
                }

                try {
                    window.localStorage.setItem(storageKey, tabKey);
                } catch (error) {
                    console.warn('Unable to store active ICU tab.', error);
                }

                const nextUrl = `${window.location.pathname}${window.location.search}#${tabKey}`;

                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', nextUrl);
                } else {
                    window.location.hash = tabKey;
                }
            };

            links.forEach(function(link) {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    setTabState(this.getAttribute('href').replace('#', ''));
                });
            });

            let initialTab = window.location.hash ? window.location.hash.replace('#', '') : '';

            if (!initialTab) {
                try {
                    initialTab = window.localStorage.getItem(storageKey) || '';
                } catch (error) {
                    initialTab = '';
                }
            }

            if (initialTab && !document.getElementById(initialTab)) {
                initialTab = '';
            }

            if (!initialTab) {
                const serverActiveLink = menu.querySelector('.list-group-item.active');
                initialTab = serverActiveLink ? serverActiveLink.getAttribute('href').replace('#', '') : '';
            }

            if (!initialTab && links.length) {
                initialTab = links[0].getAttribute('href').replace('#', '');
            }

            if (initialTab) {
                setTabState(initialTab, false);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            initIcuTabs();

            bindAddRow('addCountupRow', 'countup-wrapper', `
                <div class="feature-row border p-3 mb-3 countup-row">
                    <input type="hidden" name="countup_id[]" value="">

                    <div class="form-group">
                        <label class="required">Value</label>
                        <input type="text" name="countup_value[]" class="form-control" placeholder="Examples: 93, 20M, 8.5X, 100+">
                    </div>

                    <div class="form-group mt-2">
                        <label class="required">Label</label>
                        <input type="text" name="countup_label[]" class="form-control" placeholder="Projects Completed.">
                    </div>

                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">
                        Remove
                    </button>
                </div>
            `);

            const tabsWrapper = document.getElementById('icu-tabs-wrapper');
            const addIcuTab = document.getElementById('addIcuTab');
            const initializeIcuTabEditor = function(textarea) {
                if (!textarea || textarea.dataset.editorInitialized || !window.ClassicEditor) {
                    return;
                }

                textarea.dataset.editorInitialized = 'true';
                ClassicEditor.create(textarea).catch(function(error) {
                    textarea.dataset.editorInitialized = '';
                    console.error(error);
                });
            };

            if (tabsWrapper && addIcuTab) {
                tabsWrapper.querySelectorAll('.icu-tab-editor').forEach(initializeIcuTabEditor);

                addIcuTab.addEventListener('click', function() {
                    const indexes = Array.from(tabsWrapper.querySelectorAll('input[name^="tabs["][name$="[id]"]'))
                        .map(function(input) {
                            const match = input.name.match(/tabs\[(\d+)\]/);
                            return match ? Number(match[1]) : -1;
                        });
                    const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                    tabsWrapper.insertAdjacentHTML('beforeend', `
                        <div class="icu-tab-row feature-row border p-3 mb-3">
                            <input type="hidden" name="tabs[${index}][id]" value="">
                            <div class="form-group">
                                <label class="required">Tab Heading</label>
                                <input type="text" name="tabs[${index}][heading]" class="form-control" placeholder="Enter tab heading">
                            </div>
                            <div class="form-group mt-2">
                                <label>Bed Count</label>
                                <input type="text" name="tabs[${index}][bed_count]" class="form-control" placeholder="Example: 30 BEDS">
                            </div>
                            <div class="form-group mt-2">
                                <label class="required">Tab Content</label>
                                <textarea name="tabs[${index}][content]" rows="8" class="form-control icu-tab-editor"></textarea>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-icu-tab">Remove</button>
                        </div>
                    `);

                    initializeIcuTabEditor(tabsWrapper.querySelector(`textarea[name="tabs[${index}][content]"]`));
                });
            }

            const accreditationWrapper = document.getElementById('accreditation-wrapper');
            const addAccreditationRow = document.getElementById('addAccreditationRow');

            if (accreditationWrapper && addAccreditationRow) {
                addAccreditationRow.addEventListener('click', function() {
                    const indexes = Array.from(accreditationWrapper.querySelectorAll('input[name^="items["][name$="[id]"]'))
                        .map(function(input) {
                            const match = input.name.match(/items\[(\d+)\]/);
                            return match ? Number(match[1]) : -1;
                        });
                    const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                    accreditationWrapper.insertAdjacentHTML('beforeend', `
                        <div class="accreditation-row feature-row p-3 mb-3">
                            <input type="hidden" name="items[${index}][id]" value="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="required">Icon</label>
                                        <div class="image-box image-trigger">
                                            <div class="triangle-placeholder"></div>
                                            <img class="image-preview" style="display:none;">
                                        </div>
                                        <input type="file" name="items[${index}][icon]" accept="image/jpeg,image/png,image/webp" class="d-none image-input">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="required">Card Title</label>
                                        <input type="text" name="items[${index}][title]" class="form-control" placeholder="Enter card title">
                                    </div>
                                    <div class="form-group mt-2">
                                        <label class="required">Card Color</label>
                                        <select name="items[${index}][card_theme]" class="form-control">
                                            <option value="teal-card">Teal</option>
                                            <option value="navy-card">Navy</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-2">
                                <label class="required">Description</label>
                                <textarea name="items[${index}][description]" rows="3" class="form-control" placeholder="Enter card description"></textarea>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-accreditation-row">Remove</button>
                        </div>
                    `);
                });
            }

            document.addEventListener('click', function(event) {
                const imageTrigger = event.target.closest('.image-trigger');

                if (imageTrigger) {
                    const row = imageTrigger.closest('.feature-row');
                    const input = row ? row.querySelector('.image-input') : null;

                    if (input) {
                        input.click();
                    }
                }

                if (event.target.classList.contains('remove-row')) {
                    const row = event.target.closest('.feature-row');

                    if (row) {
                        row.remove();
                    }
                }

                const removeIcuTab = event.target.closest('.remove-icu-tab');
                if (removeIcuTab) {
                    removeIcuTab.closest('.icu-tab-row').remove();
                }

                const removeAccreditationRow = event.target.closest('.remove-accreditation-row');
                if (removeAccreditationRow) {
                    removeAccreditationRow.closest('.accreditation-row').remove();
                }
            });

            document.addEventListener('change', function(event) {
                if (event.target.classList.contains('image-input')) {
                    previewDynamicRowImage(event.target);
                }
            });
        });
    </script>
@endsection

