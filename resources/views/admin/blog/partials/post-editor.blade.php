@php
    $edit = $edit ?? null;
    $savedSections = $edit?->sections ?? collect();
    $sections = old('sections', $savedSections->toArray());
@endphp
@include('admin.blog.partials.editor-script')
<div class="card blog-admin">
    <div class="card-header">
        <div class="blog-header-copy">
            <p><i class="fi fi-br-edit mr_15_icc"></i>{{ $edit ? 'Edit' : 'Create' }} Blog</p>
            <small>Post details, article content and search settings</small>
        </div>
        <a class="btn btn-secondary" href="{{ route('admin.blog.post.index') }}">Back to Posts</a>
    </div>
    <div class="card-body">
        @if (session('success'))<div class="alert alert-success blog-success-alert" role="alert">{{ session('success') }}</div>@endif
        @if ($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <nav class="blog-editor-nav" aria-label="Blog editor sections">
            <a href="#blog-post-details" data-blog-jump>01 Post Details</a>
            <a href="#blog-article-intro" data-blog-jump>02 Article Intro</a>
            <a href="#blog-content-sections" data-blog-jump>03 Content Sections</a>
            <a href="#blog-post-seo" data-blog-jump>04 SEO Setup</a>
        </nav>
        <form method="POST" action="{{ $edit ? route('admin.blog.post.update', $edit->id) : route('admin.blog.post.store') }}" enctype="multipart/form-data" id="blog-post-form">
            @csrf
            <section class="blog-panel" id="blog-post-details">
                <div class="blog-panel-heading"><span class="blog-step">01</span><div><h3>Post Details</h3><p>The title and featured image shown on the blog listing.</p></div></div>
                <div class="blog-post-basics">
                    <div class="blog-field-grid">
                        <div class="form-group blog-field-wide">
                            <label class="required" for="title">Post Title</label>
                            <input class="form-control" type="text" name="title" id="title" required value="{{ old('title', $edit?->title) }}">
                        </div>
                        <div class="form-group">
                            <label for="slug">URL Slug</label>
                            <input class="form-control" type="text" name="slug" id="slug" value="{{ old('slug', $edit?->slug) }}">
                            <small class="form-text">Leave empty to generate the URL from the post title.</small>
                        </div>
                        <div class="form-group">
                            <label class="required" for="category">Category</label>
                            <select name="category" id="category" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                @foreach ($category as $cat)<option value="{{ $cat->id }}" @selected(old('category', $edit?->blog_category_id) == $cat->id)>{{ $cat->name }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image">Featured Image</label>
                        @include('admin.blog.partials.image-upload', ['uploadName' => 'image', 'uploadId' => 'image', 'uploadLabel' => 'Featured Image', 'uploadImage' => $edit?->image, 'uploadRequired' => false, 'removeName' => 'remove_image'])
                    </div>
                </div>
            </section>
            <section class="blog-panel" id="blog-article-intro">
                <div class="blog-panel-heading"><span class="blog-step">02</span><div><h3>Article Intro</h3><p>The introduction, publication details and main article image.</p></div></div>
                <div class="blog-field-grid">
                    <div class="form-group blog-field-wide">
                        <label for="heading">Heading</label>
                        <textarea name="heading" id="heading" class="form-control" rows="2">{{ old('heading', $edit?->heading) }}</textarea>
                    </div>
                    <div class="form-group blog-field-wide">
                        <label for="content">Description</label>
                        <textarea name="content" id="content" class="form-control blog-rich-editor" rows="6">{{ old('content', $edit?->content) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="published_at">Published</label>
                        <input type="date" name="published_at" id="published_at" class="form-control" value="{{ old('published_at', $edit?->published_at?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label for="last_updated_at">Last Updated</label>
                        <input type="date" name="last_updated_at" id="last_updated_at" class="form-control" value="{{ old('last_updated_at', $edit?->last_updated_at?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-group">
                        <label for="read_time">Read Time</label>
                        <input type="text" name="read_time" id="read_time" class="form-control" value="{{ old('read_time', $edit?->read_time) }}">
                    </div>
                    <div class="form-group">
                        <label for="sidebar_title">Sidebar Title</label>
                        <input type="text" name="sidebar_title" id="sidebar_title" class="form-control" value="{{ old('sidebar_title', $edit?->sidebar_title) }}">
                    </div>
                    <div class="form-group blog-field-wide">
                        <label for="article_image">Article Image</label>
                        @include('admin.blog.partials.image-upload', ['uploadName' => 'article_image', 'uploadId' => 'article_image', 'uploadLabel' => 'Article Image', 'uploadImage' => $edit?->article_image, 'uploadRequired' => false, 'removeName' => 'remove_article_image'])
                    </div>
                </div>
            </section>
            <section class="blog-panel" id="blog-content-sections">
                <div class="blog-panel-heading"><span class="blog-step">03</span><div><h3>Content Sections</h3><p>Add and arrange the sections shown in the article and its sidebar.</p></div></div>
                <div id="blog-sections">
                    @foreach ($sections as $index => $section)
                        @include('admin.blog.partials.section-row', ['index' => $index, 'section' => $section, 'saved' => $savedSections->firstWhere('id', $section['id'] ?? null)])
                    @endforeach
                </div>
                <button type="button" id="add-blog-section" class="btn btn-primary">+ Add Content Section</button>
            </section>
            <section class="blog-panel" id="blog-post-seo">
                <div class="blog-panel-heading"><span class="blog-step">04</span><div><h3>SEO Setup</h3><p>Search title, description and sharing image for this article.</p></div></div>
                @include('admin.blog.partials.seo-fields', ['seo' => $edit?->seo, 'useBlogUploader' => true])
            </section>
            <div class="blog-save-bar">
                <div class="blog-actions">
                    <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }} Blog</button>
                    @if ($edit)<a class="btn btn-info" href="{{ $edit->frontendUrl() }}" target="_blank" rel="noopener">View Blog</a>@endif
                    <a class="btn btn-secondary" href="{{ route('admin.blog.post.index') }}">Back to Posts</a>
                </div>
            </div>
        </form>
        <template id="blog-section-template">
            @include('admin.blog.partials.section-row', ['index' => '__INDEX__', 'section' => [], 'saved' => null])
        </template>
    </div>
</div>
