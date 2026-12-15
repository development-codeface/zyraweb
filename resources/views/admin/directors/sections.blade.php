<div class="tab-pane fade {{ $activeTab == 'planSection' ? 'show active' : '' }}" id="planSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Director Section 3</h1>
            <hr>
            <form method="POST" action="{{ route('admin.directors.plan.store') }}">
                @csrf
                <input type="hidden" name="active_tab" value="planSection">
                <input type="hidden" name="pages_id" value="{{ $id }}">
                <div class="form-group">
                    <label class="required">Title</label>
                    <input type="text" name="plan_title" class="form-control" value="{{ old('plan_title', $planSection->title ?? '') }}">
                </div>
                <div class="row">
                    @foreach (['left' => 'Left column', 'right' => 'Right column'] as $side => $label)
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="required">{{ $label }} heading</label>
                                <input type="text" name="{{ $side }}_title" class="form-control"
                                    value="{{ old($side . '_title', $planSection?->{$side . '_title'} ?? '') }}">
                            </div>
                            @php
                                $items = old('active_tab') === 'planSection'
                                    ? old($side . '_items', [])
                                    : ($planSection?->{$side . '_items'} ?? ['']);
                            @endphp
                            <div id="{{ $side }}-items-wrapper">
                                @foreach ($items as $item)
                                    <div class="feature-row border p-3 mb-3">
                                        <div class="form-group">
                                            <label class="required">Content</label>
                                            <input type="text" name="{{ $side }}_items[]" class="form-control" value="{{ $item }}">
                                        </div>
                                        <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-primary mb-3" data-add-director-row="{{ $side }}-items-wrapper" data-template="{{ $side }}-item-template">+ Add Row</button>
                            <template id="{{ $side }}-item-template">
                                <div class="feature-row border p-3 mb-3">
                                    <div class="form-group">
                                        <label class="required">Content</label>
                                        <input type="text" name="{{ $side }}_items[]" class="form-control">
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
                                </div>
                            </template>
                        </div>
                    @endforeach
                </div>
                <div class="form-group">
                    <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="tab-pane fade {{ $activeTab == 'projectSection' ? 'show active' : '' }}" id="projectSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Director Section 4</h1>
            <hr>
            <form method="POST" action="{{ route('admin.directors.project.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="active_tab" value="projectSection">
                <input type="hidden" name="pages_id" value="{{ $id }}">
                <div class="form-group">
                    <label class="required">Title</label>
                    <input type="text" name="project_title" class="form-control" value="{{ old('project_title', $projectSection->title ?? '') }}">
                </div>
                <div class="form-group">
                    <label class="required">Sub title</label>
                    <textarea name="project_sub_title" class="form-control" rows="3">{{ old('project_sub_title', $projectSection->sub_title ?? '') }}</textarea>
                </div>
                @php
                    $projects = $projectSection?->projects ?? collect();
                    if (old('active_tab') === 'projectSection') {
                        $projects = collect(old('project_heading', []))->map(function ($heading, $key) use ($projects) {
                            $saved = $projects->firstWhere('id', old('project_id.' . $key));
                            return (object) [
                                'id' => old('project_id.' . $key), 'heading' => $heading,
                                'button_text' => old('project_button_text.' . $key),
                                'url' => old('project_url.' . $key), 'image' => $saved?->image,
                            ];
                        });
                    } elseif (!$projectSection) {
                        $projects = collect([null]);
                    }
                @endphp
                <div id="project-wrapper">
                    @foreach ($projects as $index => $project)
                        @include('admin.directors.project-row', ['project' => $project, 'index' => $index])
                    @endforeach
                </div>
                <button type="button" class="btn btn-primary mb-3" data-add-director-row="project-wrapper" data-template="project-row-template">+ Add Row</button>
                <div class="form-group">
                    <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button>
                </div>
            </form>
            <template id="project-row-template">
                @include('admin.directors.project-row', ['project' => null, 'index' => 'new'])
            </template>
        </div>
    </div>
</div>
