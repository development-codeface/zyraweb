@php
    $type = $section['type'] ?? 'blog';
    $variants = $section['variants'] ?? [];
@endphp
<section class="home-media-group" data-media-section data-index="{{ $index }}">
    <div class="home-media-row home-media-group-heading"><h3>Content Group</h3><button type="button" class="btn btn-danger" data-media-remove-section>Remove Group</button></div>
    <input type="hidden" name="sections[{{ $index }}][id]" value="{{ $section['id'] ?? '' }}">
    <input type="hidden" name="sections[{{ $index }}][editor_group]" value="{{ $section['editor_group'] ?? '' }}">
    <div class="home-media-grid">
        <div class="form-group"><label for="media-{{ $index }}-tab">Home Tab <span class="text-danger">*</span></label>
            <select class="form-control" name="sections[{{ $index }}][home_media_tab_id]" id="media-{{ $index }}-tab" data-media-visible-meta="home_media_tab_id" required>
                <option value="">Select a tab</option>
                @foreach ($mediaTabs as $tab)<option value="{{ $tab->id }}" @selected(($section['home_media_tab_id'] ?? '') == $tab->id)>{{ $tab->name }}</option>@endforeach
            </select>
        </div>
        <div class="form-group"><label for="media-{{ $index }}-title">Title <span class="text-danger">*</span></label><input class="form-control" id="media-{{ $index }}-title" name="sections[{{ $index }}][title]" value="{{ $section['title'] ?? '' }}" data-media-visible-meta="title" maxlength="255" required></div>
        <div class="form-group home-media-wide"><label for="media-{{ $index }}-subtitle">Subtitle <span class="text-danger">*</span></label><input class="form-control" id="media-{{ $index }}-subtitle" name="sections[{{ $index }}][subtitle]" value="{{ $section['subtitle'] ?? '' }}" data-media-visible-meta="subtitle" maxlength="255" required></div>
    </div>
    <input type="hidden" name="sections[{{ $index }}][type]" value="{{ $type }}" data-media-type>
    <div class="home-media-type-tabs" role="tablist" aria-label="Content type">
        @foreach (['blog' => 'Blog', 'video' => 'Videos', 'news' => 'News'] as $value => $label)
            <button type="button" role="tab" class="{{ $type == $value ? 'active' : '' }}" data-media-type-button="{{ $value }}" aria-selected="{{ $type == $value ? 'true' : 'false' }}" id="media-{{ $index }}-{{ $value }}-tab" aria-controls="media-{{ $index }}-{{ $value }}-panel">{{ $label }}</button>
        @endforeach
    </div>
    @foreach (['blog', 'video', 'news'] as $value)
        <fieldset data-media-type-panel="{{ $value }}" role="tabpanel" id="media-{{ $index }}-{{ $value }}-panel" aria-labelledby="media-{{ $index }}-{{ $value }}-tab" @disabled($type != $value) @if($type != $value) hidden @endif>
            <input type="hidden" name="sections[{{ $index }}][variants][{{ $value }}][id]" value="{{ $variants[$value]['id'] ?? '' }}">
            @foreach (['home_media_tab_id', 'title', 'subtitle'] as $field)
                <input type="hidden" name="sections[{{ $index }}][variants][{{ $value }}][{{ $field }}]" value="{{ $variants[$value][$field] ?? ($type == $value ? ($section[$field] ?? '') : '') }}" data-media-meta="{{ $field }}">
            @endforeach
            <div data-media-items>
                    @foreach ($variants[$value]['items'] ?? ($type == $value ? ($section['items'] ?? []) : []) as $key => $item)
                        @php
                            $savedItem = $mediaSections->firstWhere('id', $variants[$value]['id'] ?? $section['id'] ?? null)?->items->firstWhere('id', $item['id'] ?? null);
                            $item = array_merge($savedItem?->toArray() ?? [], $item);
                            if (!empty($item['remove_image'])) $item['image'] = null;
                            if (!empty($item['remove_video'])) $item['video'] = null;
                        @endphp
                        @include('admin.home.media-item-row', ['key' => $key, 'type' => $value])
                    @endforeach
            </div>
            <button type="button" class="btn btn-secondary" data-media-add-item="{{ $value }}">+ Add {{ $value == 'video' ? 'Video' : ucfirst($value) }} Row</button>
        </fieldset>
    @endforeach
</section>
