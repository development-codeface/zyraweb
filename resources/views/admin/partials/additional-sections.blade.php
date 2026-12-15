@php
    $additionalSections = \Illuminate\Support\Facades\Schema::hasTable('page_additional_sections')
        ? \App\Models\PageAdditionalSection::where('pages_id', $pageId)->get()->keyBy('kind')
        : collect();
    $additionalActiveTab = old('active_tab', session('active_tab', ''));
@endphp
<link rel="stylesheet" href="{{ asset('assets/css/cms-additional-sections-admin.css') }}">
@foreach (['commitment' => 'Additional Content', 'faq' => 'Additional FAQ'] as $kind => $label)
    @php
        $extraSection = $additionalSections->get($kind);
        $useAdditionalOld = old('additional_kind') === $kind;
        $additionalValue = fn ($key, $default = '') => $useAdditionalOld ? old($key, $default) : $default;
        $additionalRows = $additionalValue('items', $extraSection?->items ?? []);
        $additionalRows = count($additionalRows ?? []) ? $additionalRows : [['title' => '', 'description' => '']];
    @endphp
    <div class="tab-pane fade cms-additional-pane {{ $additionalActiveTab === 'additional-' . $kind ? 'show active' : '' }}"
        id="additional-{{ $kind }}" role="tabpanel" data-additional-pane data-label="{{ $label }}">
        <div class="editor-section-head cms-section-head">
            <h2 class="editor-section-title">{{ $label }} Section</h2>
            <p>Optional. Only saved content appears on this page. Remove all items and save to hide this section.</p>
        </div>
        @if ($useAdditionalOld && $errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form class="cms-builder-form-shell" method="POST" enctype="multipart/form-data"
            action="{{ route('admin.pages.additional-sections.store', ['page' => $pageId, 'kind' => $kind]) }}" data-additional-form>
            @csrf
            <input type="hidden" name="active_tab" value="additional-{{ $kind }}">
            <input type="hidden" name="additional_kind" value="{{ $kind }}">
            @if ($kind === 'faq')
                <div class="form-group">
                    <label for="additional-faq-badge">Section Label</label>
                    <input id="additional-faq-badge" name="badge" class="form-control" maxlength="255" value="{{ $additionalValue('badge', $extraSection?->badge) }}">
                </div>
                <div class="form-group">
                    <label for="additional-faq-heading">Section Title</label>
                    <input id="additional-faq-heading" name="section_title" class="form-control" maxlength="255" value="{{ $additionalValue('section_title', $extraSection?->title) }}">
                </div>
                <div class="form-group">
                    <label for="additional-faq-introduction">Section Description</label>
                    <textarea id="additional-faq-introduction" name="section_description" class="form-control" rows="4" data-additional-editor="description">{{ $additionalValue('section_description', $extraSection?->description) }}</textarea>
                </div>
            @endif
            @php
                $additionalRemoveImage = (bool) $additionalValue('remove_image', false);
                $additionalImage = !$additionalRemoveImage && $extraSection?->image ? asset($extraSection->image) : null;
            @endphp
            <div class="form-group cms-additional-image-upload">
                <label for="additional-{{ $kind }}-image">Section Image (one image)</label>
                <button type="button" class="image-box" data-additional-image-trigger aria-label="Choose section image" aria-controls="additional-{{ $kind }}-image">
                    <span class="triangle-placeholder" data-additional-image-placeholder @if ($additionalImage) hidden @endif aria-hidden="true"></span>
                    <img @if ($additionalImage) src="{{ $additionalImage }}" @else hidden @endif alt="Section image preview" data-additional-preview>
                </button>
                <input id="additional-{{ $kind }}-image" name="image" type="file" class="d-none" accept="image/jpeg,image/png,image/webp" data-additional-image>
                <input type="hidden" name="remove_image" value="{{ $additionalRemoveImage ? 1 : 0 }}" data-additional-image-remove-flag>
                <button type="button" class="btn btn-danger btn-sm mt-2" data-additional-image-remove @if (!$additionalImage) hidden @endif>Remove Image</button>
                <small class="form-text text-muted">JPG, PNG or WebP, up to 4 MB. Leave empty to keep the saved image.</small>
            </div>
            <div data-additional-rows>
                @foreach ($additionalRows as $rowIndex => $row)
                    @include('admin.partials.additional-section-row')
                @endforeach
            </div>
            <template data-additional-template>
                @include('admin.partials.additional-section-row', ['rowIndex' => '__INDEX__', 'row' => []])
            </template>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <button type="button" class="btn btn-info" data-additional-add>Add {{ $kind === 'faq' ? 'FAQ' : 'Content' }} Item</button>
                <button type="submit" class="btn btn-success">Save {{ $label }}</button>
            </div>
        </form>
    </div>
@endforeach
<script src="{{ asset('assets/js/cms-additional-sections-admin.js') }}"></script>
