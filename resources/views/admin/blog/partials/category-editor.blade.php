@php($edit = $edit ?? null)
@include('admin.blog.partials.assets')
<div class="card blog-admin">
    <div class="card-header"><div class="blog-header-copy"><p><i class="fi fi-br-edit mr_15_icc"></i>{{ $edit ? 'Edit' : 'Create' }} Category</p><small>Organise your blog posts by topic.</small></div><a class="btn btn-secondary" href="{{ route('admin.blog.category.index') }}">Back to Categories</a></div>
    <div class="card-body">
        @if ($errors->any())<div class="alert alert-danger"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ $edit ? route('admin.blog.category.update', $edit->id) : route('admin.blog.category.store') }}" enctype="multipart/form-data">
            @csrf
            <section class="blog-panel">
                <div class="blog-panel-heading"><span class="blog-step">01</span><div><h3>Category Details</h3><p>The category name shown with your posts.</p></div></div>
                <div class="form-group">
                    <label class="required" for="name">Name</label>
                    <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $edit?->name) }}" required>
                </div>
            </section>
            <section class="blog-panel">
                <div class="blog-panel-heading"><span class="blog-step">02</span><div><h3>SEO Setup</h3><p>Optional search information for this category.</p></div></div>
                @include('admin.blog.partials.seo-fields', ['seo' => $edit?->seo, 'useBlogUploader' => true, 'seoImageHelperText' => 'Leave empty if you do not need a category SEO image.'])
            </section>
            <div class="blog-save-bar"><div class="blog-actions">
                <button class="btn btn-success" type="submit">{{ trans('global.save') }} Category</button>
                <a class="btn btn-secondary" href="{{ route('admin.blog.category.index') }}">Back to Categories</a>
            </div></div>
        </form>
    </div>
</div>
