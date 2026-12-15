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
                Hospital OT </p>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div id="hospitalOtSuccessAlert" class="alert alert-success fade show" role="alert">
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
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'operationSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#operationSection" role="tab">
                            operation
                        </a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'tabsSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#tabsSection" role="tab">
                            tabs section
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
                                    <form method="POST" action="{{ route('admin.hospital-ot.banner.store') }}"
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
                        <div class="tab-pane fade {{ $activeTab == 'countupSection' ? 'show active' : '' }}"
                            id="countupSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    @include('admin.partials.countup-section', [
                                        'formAction' => route('admin.hospital-ot.countup.store'),
                                    ])
                                </div>
                            </div>
                        </div>
                        {{-- Legacy Service Content form is intentionally inactive. --}}
                        {{--
                        <div class="tab-pane fade {{ old('active_tab') == 'contentSection' ? 'show active' : '' }}"
                            id="contentSection" role="tabpanel">
                            <h1 class="mb-3">Content Section</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.hospital-ot.content.store') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="active_tab" value="contentSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">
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
                                    <!-- LEFT -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required" for="description">
                                                {{ trans('cruds.icu.fields.description') }}
                                            </label>

                                            <textarea class="form-control {{ $errors->has('content_description') ? 'is-invalid' : '' }}"
                                                name="content_description" id="content_description" rows="2">{{ old('content_description', $content->description ?? '') }}</textarea>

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

                        <div class="tab-pane fade {{ $activeTab == 'tabsSection' ? 'show active' : '' }}"
                            id="tabsSection" role="tabpanel">
                            <h1 class="mb-3">Tabs Section</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.hospital-ot.tabs.store') }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="tabsSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">

                                <div class="form-group">
                                    <label class="required">Section Title</label>
                                    <input type="text" name="section_title"
                                        value="{{ old('section_title', $tabSection->title ?? '') }}"
                                        class="form-control @error('section_title') is-invalid @enderror"
                                        placeholder="Enter tabs section title">
                                    @error('section_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="ot-tabs-wrapper">
                                    @php
                                        $tabRows = old(
                                            'tabs',
                                            $tabs
                                                ->map(
                                                    fn($tab) => [
                                                        'id' => $tab->id,
                                                        'heading' => $tab->heading,
                                                        'content' => $tab->content,
                                                    ],
                                                )
                                                ->values()
                                                ->all(),
                                        );

                                        if (empty($tabRows)) {
                                            $tabRows = [['id' => '', 'heading' => '', 'content' => '']];
                                        }
                                    @endphp

                                    @foreach ($tabRows as $index => $tab)
                                        <div class="ot-tab-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="tabs[{{ $index }}][id]"
                                                value="{{ $tab['id'] ?? '' }}">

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
                                                <label class="required">Tab Content</label>
                                                <textarea name="tabs[{{ $index }}][content]" rows="8"
                                                    class="form-control ot-tab-editor @error("tabs.$index.content") is-invalid @enderror">{{ $tab['content'] ?? '' }}</textarea>
                                                @error("tabs.$index.content")
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <button type="button"
                                                class="btn btn-danger btn-sm mt-2 remove-ot-tab">Remove</button>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" id="addOtTab" class="btn btn-primary mb-3">+ Add Tab</button>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'operationSection' ? 'show active' : '' }}"
                            id="operationSection" role="tabpanel">
                            <h1 class="mb-3">Operation Section</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.hospital-ot.operation.store') }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="operationSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Title</label>
                                            <input type="text" name="title"
                                                value="{{ old('title', $operation->title ?? '') }}"
                                                class="form-control @error('title') is-invalid @enderror"
                                                placeholder="Enter operation section title">
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Description</label>
                                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                                                placeholder="Enter operation section description">{{ old('description', $operation->description ?? '') }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div id="operation-stats-wrapper">
                                    @php
                                        $operationStats = old(
                                            'stats',
                                            $operation?->stats
                                                ->map(
                                                    fn($stat) => [
                                                        'id' => $stat->id,
                                                        'value' => $stat->value,
                                                        'label' => $stat->label,
                                                    ],
                                                )
                                                ->values()
                                                ->all() ?? [],
                                        );

                                        if (empty($operationStats)) {
                                            $operationStats = [['id' => '', 'value' => '', 'label' => '']];
                                        }
                                    @endphp

                                    @foreach ($operationStats as $index => $stat)
                                        <div class="operation-stat-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="stats[{{ $index }}][id]"
                                                value="{{ $stat['id'] ?? '' }}">

                                            <div class="form-group">
                                                <label class="required">Value</label>
                                                <input type="text" name="stats[{{ $index }}][value]"
                                                    value="{{ $stat['value'] ?? '' }}"
                                                    class="form-control @error("stats.$index.value") is-invalid @enderror"
                                                    placeholder="Example: 12+">
                                                @error("stats.$index.value")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group mt-2">
                                                <label class="required">Label</label>
                                                <textarea name="stats[{{ $index }}][label]" rows="2"
                                                    class="form-control @error("stats.$index.label") is-invalid @enderror" placeholder="Enter statistic label">{{ $stat['label'] ?? '' }}</textarea>
                                                @error("stats.$index.label")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <button type="button"
                                                class="btn btn-danger btn-sm mt-2 remove-operation-stat">Remove</button>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" id="addOperationStat" class="btn btn-primary mb-3">+ Add
                                    Statistic</button>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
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
        const hospitalOtSuccessAlert = document.getElementById('hospitalOtSuccessAlert');

        if (hospitalOtSuccessAlert) {
            window.setTimeout(function() {
                hospitalOtSuccessAlert.classList.remove('show');
                window.setTimeout(function() {
                    hospitalOtSuccessAlert.remove();
                }, 150);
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
                    triangle.style.display = 'none';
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

        const tabsWrapper = document.getElementById('ot-tabs-wrapper');
        const addOtTab = document.getElementById('addOtTab');
        const initializeOtTabEditor = function(textarea) {
            if (!textarea || textarea.dataset.editorInitialized || !window.ClassicEditor) {
                return;
            }

            textarea.dataset.editorInitialized = 'true';
            ClassicEditor.create(textarea).catch(function(error) {
                textarea.dataset.editorInitialized = '';
                console.error(error);
            });
        };

        if (tabsWrapper && addOtTab) {
            tabsWrapper.querySelectorAll('.ot-tab-editor').forEach(initializeOtTabEditor);

            addOtTab.addEventListener('click', function() {
                const indexes = Array.from(tabsWrapper.querySelectorAll('input[name^="tabs["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/tabs\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                tabsWrapper.insertAdjacentHTML('beforeend', `
                    <div class="ot-tab-row feature-row border p-3 mb-3">
                        <input type="hidden" name="tabs[${index}][id]" value="">
                        <div class="form-group">
                            <label class="required">Tab Heading</label>
                            <input type="text" name="tabs[${index}][heading]" class="form-control" placeholder="Enter tab heading">
                        </div>
                        <div class="form-group mt-2">
                            <label class="required">Tab Content</label>
                            <textarea name="tabs[${index}][content]" rows="8" class="form-control ot-tab-editor"></textarea>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-ot-tab">Remove</button>
                    </div>
                `);

                initializeOtTabEditor(tabsWrapper.querySelector(`textarea[name="tabs[${index}][content]"]`));
            });
        }

        const operationStatsWrapper = document.getElementById('operation-stats-wrapper');
        const addOperationStat = document.getElementById('addOperationStat');

        if (operationStatsWrapper && addOperationStat) {
            addOperationStat.addEventListener('click', function() {
                const indexes = Array.from(operationStatsWrapper.querySelectorAll(
                        'input[name^="stats["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/stats\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                operationStatsWrapper.insertAdjacentHTML('beforeend', `
                    <div class="operation-stat-row feature-row border p-3 mb-3">
                        <input type="hidden" name="stats[${index}][id]" value="">
                        <div class="form-group">
                            <label class="required">Value</label>
                            <input type="text" name="stats[${index}][value]" class="form-control" placeholder="Example: 12+">
                        </div>
                        <div class="form-group mt-2">
                            <label class="required">Label</label>
                            <textarea name="stats[${index}][label]" rows="2" class="form-control" placeholder="Enter statistic label"></textarea>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-operation-stat">Remove</button>
                    </div>
                `);
            });
        }


        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }

            const removeOtTab = e.target.closest('.remove-ot-tab');
            if (removeOtTab) {
                removeOtTab.closest('.ot-tab-row').remove();
            }

            const removeOperationStat = e.target.closest('.remove-operation-stat');
            if (removeOperationStat) {
                removeOperationStat.closest('.operation-stat-row').remove();
            }
        });
    </script>
@endsection
