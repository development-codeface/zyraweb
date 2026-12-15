@php
    $tabRows = old('tabs', $mediaTabs->toArray());
    $sectionRows = collect(old('sections', $mediaSections->toArray()))
        ->groupBy(fn ($row, $key) => $row['editor_group'] ?? 'section-' . ($row['id'] ?? $key))
        ->map(function ($rows) {
            $group = $rows->first();
            $group['variants'] = $group['variants'] ?? $rows->keyBy('type')->all();
            return $group;
        })->values()->all();
@endphp
<link rel="stylesheet" href="{{ asset('css/home-media-admin.css') }}">
<script src="{{ asset('js/home-media-admin.js') }}?v=20261102-2" defer></script>
<div class="tab-pane fade {{ $activeTab == 'mediaTabs' ? 'show active' : '' }} home-media-editor" id="mediaTabs" role="tabpanel">
    <h1>Tabs</h1>
    <p class="section-copy">Create the tab names shown above the home page blog cards. Rows appear in the order saved. Removing a tab also removes its content groups.</p>
    @if ($errors->any() && $activeTab == 'mediaTabs')<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form action="{{ route('admin.home.media-tabs.store', $id) }}" method="POST">
        @csrf
        <input type="hidden" name="active_tab" value="mediaTabs">
        <div data-media-tabs>
            @foreach ($tabRows as $index => $tab)
                @include('admin.home.media-tab-row', ['index' => $index, 'tab' => $tab])
            @endforeach
        </div>
        <button type="button" class="btn btn-secondary" data-media-add-tab>+ Add Tab</button>
        <button class="btn btn-success" type="submit">Save Tabs</button>
    </form>
    <template data-media-tab-template>@include('admin.home.media-tab-row', ['index' => '__TAB__', 'tab' => []])</template>
</div>
<div class="tab-pane fade {{ $activeTab == 'mediaBlog' ? 'show active' : '' }} home-media-editor" id="mediaBlog" role="tabpanel">
    <h1>Blog Section</h1>
    <p class="section-copy">Choose a home tab, enter its heading, then add Blog, Videos or News rows. Add more content groups to show different content under the same tab.</p>
    @if ($errors->any() && $activeTab == 'mediaBlog')<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if ($mediaTabs->isEmpty())<div class="alert alert-info">Create and save at least one tab in home 6 before adding content.</div>@endif
    <form action="{{ route('admin.home.media-sections.store', $id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="active_tab" value="mediaBlog">
        <div data-media-sections>
            @foreach ($sectionRows as $index => $section)
                @include('admin.home.media-section-row', ['index' => $index, 'section' => $section])
            @endforeach
        </div>
        <button type="button" class="btn btn-secondary" data-media-add-section @disabled($mediaTabs->isEmpty())>+ Add Content Group</button>
        <button class="btn btn-success" type="submit" @disabled($mediaTabs->isEmpty())>Save Blog Section</button>
    </form>
    <template data-media-section-template>@include('admin.home.media-section-row', ['index' => '__SECTION__', 'section' => []])</template>
    @foreach (['blog', 'video', 'news'] as $itemType)
        <template data-media-item-template="{{ $itemType }}">@include('admin.home.media-item-row', ['index' => '__SECTION__', 'key' => '__ITEM__', 'item' => [], 'type' => $itemType])</template>
    @endforeach
</div>
