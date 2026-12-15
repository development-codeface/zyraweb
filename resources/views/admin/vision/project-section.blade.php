<div class="tab-pane fade {{ $activeTab == 'projectSection' ? 'show active' : '' }}" id="projectSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Vision Section 4</h1>
            <hr>
            <form method="POST" action="{{ route('admin.our-vision.project.store') }}" enctype="multipart/form-data">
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
                        @include('admin.vision.project-row', ['project' => $project, 'index' => $index])
                    @endforeach
                </div>
                <button type="button" class="btn btn-primary mb-3" data-add-vision-row="project-wrapper" data-template="project-row-template">+ Add Row</button>
                <div class="form-group">
                    <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button>
                </div>
            </form>
            <template id="project-row-template">
                @include('admin.vision.project-row', ['project' => null, 'index' => 'new'])
            </template>
        </div>
    </div>
</div>
