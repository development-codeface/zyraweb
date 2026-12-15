<div class="tab-pane fade {{ $activeTab == 'blogSection' ? 'show active' : '' }}" id="blogSection" role="tabpanel">
    <form method="POST" action="{{ route('admin.Specialities.blog.store') }}">
        @csrf
        <input type="hidden" name="active_tab" value="blogSection">
        <input type="hidden" name="pages_id" value="{{ $pageId }}">
        <input type="hidden" name="department_id" value="{{ $departmentId }}">
        <div class="form-group">
            <label class="required" for="blog_section_title">Section Title</label>
            <input type="text" name="blog_section_title" id="blog_section_title" value="{{ old('blog_section_title', $blogSection->title ?? '') }}"
                class="form-control @error('blog_section_title') is-invalid @enderror" placeholder="Enter section title" required>
            @error('blog_section_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @php
            $savedBlogIds = $blogSection ? $blogSection->blogs->modelKeys() : [];
            $selectedBlogIds = old('active_tab') === 'blogSection' ? old('selected_blog_ids', []) : $savedBlogIds;
        @endphp
        @error('selected_blog_ids')<div class="text-danger">{{ $message }}</div>@enderror
        <div id="blog-wrapper">
            @foreach ($selectedBlogIds as $index => $selectedId)
                @include('admin.spaciality.partials.blog-row')
            @endforeach
        </div>
        <button type="button" id="addBlogRow" class="btn btn-primary mb-3">+ Add Blog Row</button>
        <div class="form-group"><button type="submit" class="btn btn-success">Save Blog Section</button></div>
    </form>
    <template id="speciality-blog-template">
        @include('admin.spaciality.partials.blog-row', ['index' => '__INDEX__', 'selectedId' => null])
    </template>
</div>
