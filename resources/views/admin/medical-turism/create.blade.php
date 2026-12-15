@extends('layouts.admin')
@section('content')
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
        }

        .col-md-3 {
            align-self: flex-start;
        }
    </style>

    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>{{ trans('global.create') }} Medical Turism</p>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div id="medicalTurismSuccessAlert" class="alert alert-success fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'bannerSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#bannerSection" role="tab">Medical banner</a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'tabsSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#tabsSection" role="tab">Tabs Section</a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'contentSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#contentSection" role="tab">Medical content</a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'medicalTripSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#medicalTripSection" role="tab">Medical Trip</a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'supportSection' ? 'active' : '' }}"
                            data-bs-toggle="tab" href="#supportSection" role="tab">Support Banner</a>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="tab-content">
                        <div class="tab-pane fade {{ $activeTab == 'bannerSection' ? 'show active' : '' }}"
                            id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="{{ route('admin.medical-turism.banner.store') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="pages_id" value="{{ $id }}">
                                        <input type="hidden" name="banner_id" value="{{ $banner->id ?? '' }}">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="title">{{ trans('cruds.spaciality.fields.title') }}</label>
                                                    <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                                                        type="text" name="title" placeholder="Enter title" id="title"
                                                        value="{{ old('title', $banner->title ?? '') }}">
                                                    @if ($errors->has('title'))
                                                        <div class="invalid-feedback">{{ $errors->first('title') }}</div>
                                                    @endif
                                                    <span class="help-block">{{ trans('cruds.spaciality.fields.name_helper') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="button_text">{{ trans('cruds.spaciality.fields.button_text') }}</label>
                                                    <input class="form-control {{ $errors->has('button_text') ? 'is-invalid' : '' }}"
                                                        type="text" name="button_text" id="button_text"
                                                        value="{{ old('button_text', $banner->button_text ?? '') }}"
                                                        placeholder="Enter button text">
                                                    @if ($errors->has('button_text'))
                                                        <div class="invalid-feedback">{{ $errors->first('button_text') }}</div>
                                                    @endif
                                                    <span class="help-block">{{ trans('cruds.spaciality.fields.name_helper') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="required" for="banner_description">{{ trans('cruds.spaciality.fields.description') }}</label>
                                            <textarea class="form-control {{ $errors->has('banner_description') ? 'is-invalid' : '' }}"
                                                name="banner_description" id="banner_description" rows="2">{{ old('banner_description', $banner->description ?? '') }}</textarea>
                                            @if ($errors->has('banner_description'))
                                                <div class="invalid-feedback">{{ $errors->first('banner_description') }}</div>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label class="required">Image</label>
                                            <div class="image-box" onclick="document.getElementById('image').click();">
                                                @if (isset($banner) && $banner->image)
                                                    <img src="{{ asset($banner->image) }}" id="imagePreview" style="width:100%; display:block;">
                                                @else
                                                    <div class="triangle-placeholder" id="trianglePlaceholder"></div>
                                                    <img id="imagePreview" style="display:none;">
                                                @endif
                                            </div>
                                            <input type="file" name="image" id="image" accept="image/*"
                                                class="d-none {{ $errors->has('image') ? 'is-invalid' : '' }}"
                                                onchange="previewImage(this)">
                                            @if ($errors->has('image'))
                                                <div class="invalid-feedback">{{ $errors->first('image') }}</div>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'tabsSection' ? 'show active' : '' }}"
                            id="tabsSection" role="tabpanel">
                            <h1 class="mb-3">Tabs Section</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.medical-turism.tabs.store') }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="tabsSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">

                                <div id="medical-turism-tabs-wrapper">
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
                                        <div class="medical-turism-tab-row feature-row border p-3 mb-3">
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
                                                    class="form-control medical-turism-tab-editor @error("tabs.$index.content") is-invalid @enderror">{{ $tab['content'] ?? '' }}</textarea>
                                                @error("tabs.$index.content")
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-medical-turism-tab">Remove</button>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" id="addMedicalTurismTab" class="btn btn-primary mb-3">+ Add Tab</button>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'contentSection' ? 'show active' : '' }}"
                            id="contentSection" role="tabpanel">
                            <h1 class="mb-3">Content Section</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.medical-turism.content.store') }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="contentSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">
                                <input type="hidden" name="content_id" value="{{ $content->id ?? '' }}">

                                <div class="form-group">
                                    <label class="required">Title</label>
                                    <input type="text" name="title"
                                        class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                                        value="{{ old('title', $content->title ?? '') }}" placeholder="Enter title">
                                    @if ($errors->has('title'))
                                        <div class="invalid-feedback">{{ $errors->first('title') }}</div>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="required">Sub Title</label>
                                    <input type="text" name="sub_title"
                                        class="form-control {{ $errors->has('sub_title') ? 'is-invalid' : '' }}"
                                        value="{{ old('sub_title', $content->sub_title ?? '') }}" placeholder="Enter sub title">
                                    @if ($errors->has('sub_title'))
                                        <div class="invalid-feedback">{{ $errors->first('sub_title') }}</div>
                                    @endif
                                </div>

                                <div id="content-wrapper">
                                    @php
                                        $contentRows = [];
                                        if (is_array(old('heading'))) {
                                            foreach (old('heading') as $index => $heading) {
                                                $contentRows[] = [
                                                    'id' => old('sub_content_id')[$index] ?? '',
                                                    'icon' => old('icon')[$index] ?? '',
                                                    'heading' => $heading,
                                                    'description' => old('description')[$index] ?? '',
                                                ];
                                            }
                                        } elseif (isset($content) && $content->subContents->isNotEmpty()) {
                                            $contentRows = $content->subContents->map(fn ($sub) => [
                                                'id' => $sub->id,
                                                'icon' => $sub->icon,
                                                'heading' => $sub->heading,
                                                'description' => $sub->description,
                                            ])->all();
                                        }

                                        if (empty($contentRows)) {
                                            $contentRows = [['id' => '', 'icon' => '', 'heading' => '', 'description' => '']];
                                        }
                                    @endphp

                                    @foreach ($contentRows as $index => $row)
                                        <div class="feature-row border p-3 mb-3">
                                            <input type="hidden" name="sub_content_id[]" value="{{ $row['id'] ?? '' }}">
                                            <div class="form-group">
                                                <label class="required">SVG Icon</label>
                                                <textarea name="icon[]" rows="5"
                                                    class="form-control @error("icon.$index") is-invalid @enderror"
                                                    placeholder="Paste SVG code">{{ $row['icon'] ?? '' }}</textarea>
                                                @error("icon.$index")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group mt-2">
                                                <label class="required">Heading</label>
                                                <input type="text" name="heading[]" value="{{ $row['heading'] ?? '' }}"
                                                    class="form-control @error("heading.$index") is-invalid @enderror">
                                                @error("heading.$index")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group mt-2">
                                                <label class="required">Description</label>
                                                <textarea name="description[]" rows="3"
                                                    class="form-control @error("description.$index") is-invalid @enderror">{{ $row['description'] ?? '' }}</textarea>
                                                @error("description.$index")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-content-row">Remove</button>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" id="addContentRow" class="btn btn-primary mb-3">+ Add Row</button>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'medicalTripSection' ? 'show active' : '' }}"
                            id="medicalTripSection" role="tabpanel">
                            <h1 class="mb-3">Medical Trip Section</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.medical-turism.medical.store') }}">
                                @csrf
                                <input type="hidden" name="active_tab" value="medicalTripSection">
                                <input type="hidden" name="medical_id" value="{{ $medical->id ?? '' }}">
                                <input type="hidden" name="pages_id" value="{{ $id }}">

                                <div class="form-group">
                                    <label class="required">Title</label>
                                    <input type="text" name="title"
                                        class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                                        value="{{ old('title', $medical->title ?? '') }}" placeholder="Enter title">
                                    @if ($errors->has('title'))
                                        <div class="invalid-feedback">{{ $errors->first('title') }}</div>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="required">Sub Title</label>
                                    <input type="text" name="sub_title"
                                        class="form-control {{ $errors->has('sub_title') ? 'is-invalid' : '' }}"
                                        value="{{ old('sub_title', $medical->sub_title ?? '') }}" placeholder="Enter sub title">
                                    @if ($errors->has('sub_title'))
                                        <div class="invalid-feedback">{{ $errors->first('sub_title') }}</div>
                                    @endif
                                </div>

                                <div id="medical-trip-wrapper">
                                    @php
                                        $medicalRows = old('medical', isset($medical) ? $medical->contents->toArray() : []);
                                        if (empty($medicalRows)) {
                                            $medicalRows = [[]];
                                        }
                                    @endphp

                                    @foreach ($medicalRows as $index => $item)
                                        <div class="medical-trip-row border p-3 mb-3">
                                            <input type="hidden" name="medical[{{ $index }}][content_id]"
                                                value="{{ $item['id'] ?? $item['content_id'] ?? '' }}">

                                            <div class="form-group mt-2">
                                                <label>SVG Icon</label>
                                                <textarea name="medical[{{ $index }}][icon]" rows="5"
                                                    class="form-control @error("medical.$index.icon") is-invalid @enderror"
                                                    placeholder="Paste SVG code">{{ old("medical.$index.icon", $item['icon'] ?? '') }}</textarea>
                                                @error("medical.$index.icon")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group mt-2">
                                                <label class="required">Heading</label>
                                                <input type="text" name="medical[{{ $index }}][heading]"
                                                    value="{{ old("medical.$index.heading", $item['heading'] ?? '') }}"
                                                    class="form-control @error("medical.$index.heading") is-invalid @enderror">
                                                @error("medical.$index.heading")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group mt-2">
                                                <label class="required">Description</label>
                                                <textarea name="medical[{{ $index }}][description]"
                                                    class="form-control @error("medical.$index.description") is-invalid @enderror">{{ old("medical.$index.description", $item['description'] ?? '') }}</textarea>
                                                @error("medical.$index.description")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group mt-3">
                                                <label>Texts</label>
                                                <div class="extra-text-wrapper">
                                                    @php
                                                        $texts = old("medical.$index.texts", $item['subcontents'] ?? [['id' => '', 'text' => '']]);
                                                    @endphp
                                                    @foreach ($texts as $textIndex => $textItem)
                                                        <div class="input-group mb-2">
                                                            <input type="hidden"
                                                                name="medical[{{ $index }}][texts][{{ $textIndex }}][sub_content_id]"
                                                                value="{{ $textItem['id'] ?? $textItem['sub_content_id'] ?? '' }}">
                                                            <input type="text"
                                                                name="medical[{{ $index }}][texts][{{ $textIndex }}][text]"
                                                                value="{{ $textItem['text'] ?? '' }}"
                                                                class="form-control @error("medical.$index.texts.$textIndex.text") is-invalid @enderror">
                                                            <button type="button" class="btn btn-danger remove-medical-text">Remove</button>
                                                            @error("medical.$index.texts.$textIndex.text")
                                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-info btn-sm add-medical-text mt-2">+ Add Text</button>
                                            </div>

                                            <button type="button" class="btn btn-danger btn-sm remove-medical-row">Remove</button>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" id="addMedicalTripRow" class="btn btn-primary mb-3">+ Add Row</button>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'supportSection' ? 'show active' : '' }}"
                            id="supportSection" role="tabpanel">
                            <h1 class="mb-3">International Patient Support Banner</h1>
                            <hr>
                            <form method="POST" action="{{ route('admin.medical-turism.support.store') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="active_tab" value="supportSection">
                                <input type="hidden" name="pages_id" value="{{ $id }}">
                                <input type="hidden" name="support_id" value="{{ $support->id ?? '' }}">

                                <div class="form-group">
                                    <label class="required">Title</label>
                                    <input type="text" name="title"
                                        class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                                        value="{{ old('title', $support->title ?? '') }}" placeholder="Enter title">
                                    @if ($errors->has('title'))
                                        <div class="invalid-feedback">{{ $errors->first('title') }}</div>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="required">Description</label>
                                    <textarea name="description" rows="3"
                                        class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $support->description ?? '') }}</textarea>
                                    @if ($errors->has('description'))
                                        <div class="invalid-feedback">{{ $errors->first('description') }}</div>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label class="required">Background Image</label>
                                    <div class="image-box" onclick="document.getElementById('supportBackgroundImage').click();">
                                        @if (!empty($support->background_image))
                                            <img src="{{ asset($support->background_image) }}" id="supportBackgroundImagePreview"
                                                style="width:100%; display:block;">
                                        @else
                                            <div class="triangle-placeholder" id="supportBackgroundImagePlaceholder"></div>
                                            <img id="supportBackgroundImagePreview" style="display:none;">
                                        @endif
                                    </div>
                                    <input type="file" name="background_image" id="supportBackgroundImage" accept="image/*"
                                        class="d-none {{ $errors->has('background_image') ? 'is-invalid' : '' }}"
                                        onchange="previewSupportBackgroundImage(this)">
                                    @if ($errors->has('background_image'))
                                        <div class="invalid-feedback">{{ $errors->first('background_image') }}</div>
                                    @endif
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Call Number</label>
                                            <input type="text" name="call_number"
                                                class="form-control {{ $errors->has('call_number') ? 'is-invalid' : '' }}"
                                                value="{{ old('call_number', $support->call_number ?? '') }}"
                                                placeholder="Enter call number">
                                            @if ($errors->has('call_number'))
                                                <div class="invalid-feedback">{{ $errors->first('call_number') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">WhatsApp Number</label>
                                            <input type="text" name="whatsapp_number"
                                                class="form-control {{ $errors->has('whatsapp_number') ? 'is-invalid' : '' }}"
                                                value="{{ old('whatsapp_number', $support->whatsapp_number ?? '') }}"
                                                placeholder="Enter WhatsApp number with country code">
                                            @if ($errors->has('whatsapp_number'))
                                                <div class="invalid-feedback">{{ $errors->first('whatsapp_number') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Call Button Text</label>
                                            <input type="text" name="call_button_text"
                                                class="form-control {{ $errors->has('call_button_text') ? 'is-invalid' : '' }}"
                                                value="{{ old('call_button_text', $support->call_button_text ?? '') }}"
                                                placeholder="Enter call button text">
                                            @if ($errors->has('call_button_text'))
                                                <div class="invalid-feedback">{{ $errors->first('call_button_text') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">WhatsApp Button Text</label>
                                            <input type="text" name="whatsapp_button_text"
                                                class="form-control {{ $errors->has('whatsapp_button_text') ? 'is-invalid' : '' }}"
                                                value="{{ old('whatsapp_button_text', $support->whatsapp_button_text ?? '') }}"
                                                placeholder="Enter WhatsApp button text">
                                            @if ($errors->has('whatsapp_button_text'))
                                                <div class="invalid-feedback">{{ $errors->first('whatsapp_button_text') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo])
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        const medicalTurismSuccessAlert = document.getElementById('medicalTurismSuccessAlert');

        if (medicalTurismSuccessAlert) {
            window.setTimeout(function() {
                medicalTurismSuccessAlert.classList.remove('show');
                window.setTimeout(function() {
                    medicalTurismSuccessAlert.remove();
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
                const placeholder = document.getElementById('trianglePlaceholder');
                image.src = event.target.result;
                image.style.display = 'block';
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }

        function previewSupportBackgroundImage(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function(event) {
                const image = document.getElementById('supportBackgroundImagePreview');
                const placeholder = document.getElementById('supportBackgroundImagePlaceholder');
                image.src = event.target.result;
                image.style.display = 'block';
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const tabsWrapper = document.getElementById('medical-turism-tabs-wrapper');
            const addTabButton = document.getElementById('addMedicalTurismTab');

            const initializeTabEditor = function(textarea) {
                if (!textarea || textarea.dataset.editorInitialized || !window.ClassicEditor) {
                    return;
                }

                textarea.dataset.editorInitialized = 'true';
                ClassicEditor.create(textarea).catch(function(error) {
                    textarea.dataset.editorInitialized = '';
                    console.error(error);
                });
            };

            if (tabsWrapper && addTabButton) {
                tabsWrapper.querySelectorAll('.medical-turism-tab-editor').forEach(initializeTabEditor);

                addTabButton.addEventListener('click', function() {
                    const ids = Array.from(tabsWrapper.querySelectorAll('input[name^="tabs["][name$="[id]"]'))
                        .map(function(input) {
                            const match = input.name.match(/tabs\[(\d+)\]/);
                            return match ? Number(match[1]) : -1;
                        });
                    const index = ids.length ? Math.max.apply(null, ids) + 1 : 0;

                    tabsWrapper.insertAdjacentHTML('beforeend', `
                        <div class="medical-turism-tab-row feature-row border p-3 mb-3">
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
                                <textarea name="tabs[${index}][content]" rows="8" class="form-control medical-turism-tab-editor"></textarea>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-medical-turism-tab">Remove</button>
                        </div>
                    `);

                    initializeTabEditor(tabsWrapper.querySelector(`textarea[name="tabs[${index}][content]"]`));
                });
            }

            const addContentRow = document.getElementById('addContentRow');
            if (addContentRow) {
                addContentRow.addEventListener('click', function() {
                    document.getElementById('content-wrapper').insertAdjacentHTML('beforeend', `
                        <div class="feature-row border p-3 mb-3">
                            <input type="hidden" name="sub_content_id[]" value="">
                            <div class="form-group">
                                <label class="required">SVG Icon</label>
                                <textarea name="icon[]" rows="5" class="form-control" placeholder="Paste SVG code"></textarea>
                            </div>
                            <div class="form-group mt-2">
                                <label class="required">Heading</label>
                                <input type="text" name="heading[]" class="form-control">
                            </div>
                            <div class="form-group mt-2">
                                <label class="required">Description</label>
                                <textarea name="description[]" rows="3" class="form-control"></textarea>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-content-row">Remove</button>
                        </div>
                    `);
                });
            }

            const addMedicalTripRow = document.getElementById('addMedicalTripRow');
            if (addMedicalTripRow) {
                addMedicalTripRow.addEventListener('click', function() {
                    const wrapper = document.getElementById('medical-trip-wrapper');
                    const ids = Array.from(wrapper.querySelectorAll('input[name^="medical["][name$="[content_id]"]'))
                        .map(function(input) {
                            const match = input.name.match(/medical\[(\d+)\]/);
                            return match ? Number(match[1]) : -1;
                        });
                    const index = ids.length ? Math.max.apply(null, ids) + 1 : 0;

                    wrapper.insertAdjacentHTML('beforeend', `
                        <div class="medical-trip-row border p-3 mb-3">
                            <input type="hidden" name="medical[${index}][content_id]" value="">
                            <div class="form-group mt-2">
                                <label>SVG Icon</label>
                                <textarea name="medical[${index}][icon]" rows="5" class="form-control" placeholder="Paste SVG code"></textarea>
                            </div>
                            <div class="form-group mt-2">
                                <label class="required">Heading</label>
                                <input type="text" name="medical[${index}][heading]" class="form-control">
                            </div>
                            <div class="form-group mt-2">
                                <label class="required">Description</label>
                                <textarea name="medical[${index}][description]" class="form-control"></textarea>
                            </div>
                            <div class="form-group mt-3">
                                <label>Texts</label>
                                <div class="extra-text-wrapper">
                                    <div class="input-group mb-2">
                                        <input type="hidden" name="medical[${index}][texts][0][sub_content_id]" value="">
                                        <input type="text" name="medical[${index}][texts][0][text]" class="form-control">
                                        <button type="button" class="btn btn-danger remove-medical-text">Remove</button>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-info btn-sm add-medical-text mt-2">+ Add Text</button>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-medical-row">Remove</button>
                        </div>
                    `);
                });
            }

            document.addEventListener('click', function(event) {
                const tabRemoveButton = event.target.closest('.remove-medical-turism-tab');
                if (tabRemoveButton) {
                    tabRemoveButton.closest('.medical-turism-tab-row').remove();
                    return;
                }

                const contentRemoveButton = event.target.closest('.remove-content-row');
                if (contentRemoveButton) {
                    contentRemoveButton.closest('.feature-row').remove();
                    return;
                }

                const addTextButton = event.target.closest('.add-medical-text');
                if (addTextButton) {
                    const row = addTextButton.closest('.medical-trip-row');
                    const wrapper = row.querySelector('.extra-text-wrapper');
                    const contentId = row.querySelector('input[name$="[content_id]"]');
                    const match = contentId.name.match(/medical\[(\d+)\]/);
                    const rowIndex = match ? match[1] : 0;
                    const textIndex = wrapper.querySelectorAll('.input-group').length;

                    wrapper.insertAdjacentHTML('beforeend', `
                        <div class="input-group mb-2">
                            <input type="hidden" name="medical[${rowIndex}][texts][${textIndex}][sub_content_id]" value="">
                            <input type="text" name="medical[${rowIndex}][texts][${textIndex}][text]" class="form-control">
                            <button type="button" class="btn btn-danger remove-medical-text">Remove</button>
                        </div>
                    `);
                    return;
                }

                const textRemoveButton = event.target.closest('.remove-medical-text');
                if (textRemoveButton) {
                    textRemoveButton.closest('.input-group').remove();
                    return;
                }

                const medicalRemoveButton = event.target.closest('.remove-medical-row');
                if (medicalRemoveButton) {
                    medicalRemoveButton.closest('.medical-trip-row').remove();
                }
            });
        });
    </script>
@endsection
