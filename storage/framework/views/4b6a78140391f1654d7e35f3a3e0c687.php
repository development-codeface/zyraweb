<?php
    $edit = $edit ?? null;
    $savedSections = $edit?->sections ?? collect();
    $sections = old('sections', $savedSections->toArray());
?>
<?php echo $__env->make('admin.blog.partials.editor-script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="card blog-admin">
    <div class="card-header">
        <div class="blog-header-copy">
            <p><i class="fi fi-br-edit mr_15_icc"></i><?php echo e($edit ? 'Edit' : 'Create'); ?> Blog</p>
            <small>Post details, article content and search settings</small>
        </div>
        <a class="btn btn-secondary" href="<?php echo e(route('admin.blog.post.index')); ?>">Back to Posts</a>
    </div>
    <div class="card-body">
        <?php if(session('success')): ?><div class="alert alert-success blog-success-alert" role="alert"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>
        <nav class="blog-editor-nav" aria-label="Blog editor sections">
            <a href="#blog-post-details" data-blog-jump>01 Post Details</a>
            <a href="#blog-article-intro" data-blog-jump>02 Article Intro</a>
            <a href="#blog-content-sections" data-blog-jump>03 Content Sections</a>
            <a href="#blog-post-seo" data-blog-jump>04 SEO Setup</a>
        </nav>
        <form method="POST" action="<?php echo e($edit ? route('admin.blog.post.update', $edit->id) : route('admin.blog.post.store')); ?>" enctype="multipart/form-data" id="blog-post-form">
            <?php echo csrf_field(); ?>
            <section class="blog-panel" id="blog-post-details">
                <div class="blog-panel-heading"><span class="blog-step">01</span><div><h3>Post Details</h3><p>The title and featured image shown on the blog listing.</p></div></div>
                <div class="blog-post-basics">
                    <div class="blog-field-grid">
                        <div class="form-group blog-field-wide">
                            <label class="required" for="title">Post Title</label>
                            <input class="form-control" type="text" name="title" id="title" required value="<?php echo e(old('title', $edit?->title)); ?>">
                        </div>
                        <div class="form-group">
                            <label for="slug">URL Slug</label>
                            <input class="form-control" type="text" name="slug" id="slug" value="<?php echo e(old('slug', $edit?->slug)); ?>">
                            <small class="form-text">Leave empty to generate the URL from the post title.</small>
                        </div>
                        <div class="form-group">
                            <label class="required" for="category">Category</label>
                            <select name="category" id="category" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($cat->id); ?>" <?php if(old('category', $edit?->blog_category_id) == $cat->id): echo 'selected'; endif; ?>><?php echo e($cat->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="image">Featured Image</label>
                        <?php echo $__env->make('admin.blog.partials.image-upload', ['uploadName' => 'image', 'uploadId' => 'image', 'uploadLabel' => 'Featured Image', 'uploadImage' => $edit?->image, 'uploadRequired' => false, 'removeName' => 'remove_image'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            </section>
            <section class="blog-panel" id="blog-article-intro">
                <div class="blog-panel-heading"><span class="blog-step">02</span><div><h3>Article Intro</h3><p>The introduction, publication details and main article image.</p></div></div>
                <div class="blog-field-grid">
                    <div class="form-group blog-field-wide">
                        <label for="heading">Heading</label>
                        <textarea name="heading" id="heading" class="form-control" rows="2"><?php echo e(old('heading', $edit?->heading)); ?></textarea>
                    </div>
                    <div class="form-group blog-field-wide">
                        <label for="content">Description</label>
                        <textarea name="content" id="content" class="form-control blog-rich-editor" rows="6"><?php echo e(old('content', $edit?->content)); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="published_at">Published</label>
                        <input type="date" name="published_at" id="published_at" class="form-control" value="<?php echo e(old('published_at', $edit?->published_at?->format('Y-m-d'))); ?>">
                    </div>
                    <div class="form-group">
                        <label for="last_updated_at">Last Updated</label>
                        <input type="date" name="last_updated_at" id="last_updated_at" class="form-control" value="<?php echo e(old('last_updated_at', $edit?->last_updated_at?->format('Y-m-d'))); ?>">
                    </div>
                    <div class="form-group">
                        <label for="read_time">Read Time</label>
                        <input type="text" name="read_time" id="read_time" class="form-control" value="<?php echo e(old('read_time', $edit?->read_time)); ?>">
                    </div>
                    <div class="form-group">
                        <label for="sidebar_title">Sidebar Title</label>
                        <input type="text" name="sidebar_title" id="sidebar_title" class="form-control" value="<?php echo e(old('sidebar_title', $edit?->sidebar_title)); ?>">
                    </div>
                    <div class="form-group blog-field-wide">
                        <label for="article_image">Article Image</label>
                        <?php echo $__env->make('admin.blog.partials.image-upload', ['uploadName' => 'article_image', 'uploadId' => 'article_image', 'uploadLabel' => 'Article Image', 'uploadImage' => $edit?->article_image, 'uploadRequired' => false, 'removeName' => 'remove_article_image'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            </section>
            <section class="blog-panel" id="blog-content-sections">
                <div class="blog-panel-heading"><span class="blog-step">03</span><div><h3>Content Sections</h3><p>Add and arrange the sections shown in the article and its sidebar.</p></div></div>
                <div id="blog-sections">
                    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('admin.blog.partials.section-row', ['index' => $index, 'section' => $section, 'saved' => $savedSections->firstWhere('id', $section['id'] ?? null)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button type="button" id="add-blog-section" class="btn btn-primary">+ Add Content Section</button>
            </section>
            <section class="blog-panel" id="blog-post-seo">
                <div class="blog-panel-heading"><span class="blog-step">04</span><div><h3>SEO Setup</h3><p>Search title, description and sharing image for this article.</p></div></div>
                <?php echo $__env->make('admin.blog.partials.seo-fields', ['seo' => $edit?->seo, 'useBlogUploader' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </section>
            <div class="blog-save-bar">
                <div class="blog-actions">
                    <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?> Blog</button>
                    <?php if($edit): ?><a class="btn btn-info" href="<?php echo e($edit->frontendUrl()); ?>" target="_blank" rel="noopener">View Blog</a><?php endif; ?>
                    <a class="btn btn-secondary" href="<?php echo e(route('admin.blog.post.index')); ?>">Back to Posts</a>
                </div>
            </div>
        </form>
        <template id="blog-section-template">
            <?php echo $__env->make('admin.blog.partials.section-row', ['index' => '__INDEX__', 'section' => [], 'saved' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </template>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/blog/partials/post-editor.blade.php ENDPATH**/ ?>