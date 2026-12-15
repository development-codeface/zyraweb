<?php
    $seoImageHelperText = $seoImageHelperText ?? 'Leave empty if you do not need a separate SEO image.';
?>

<div class="row mt-4">
    <div class="col-md-12">
        <h5 class="mb-3">SEO Details</h5>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="seo_title">SEO Title</label>
            <input class="form-control <?php echo e($errors->has('seo_title') ? 'is-invalid' : ''); ?>" type="text"
                name="seo_title" id="seo_title" value="<?php echo e(old('seo_title', $seo?->title)); ?>">
            <?php if($errors->has('seo_title')): ?>
                <div class="invalid-feedback">
                    <?php echo e($errors->first('seo_title')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="seo_author">SEO Author</label>
            <input class="form-control <?php echo e($errors->has('seo_author') ? 'is-invalid' : ''); ?>" type="text"
                name="seo_author" id="seo_author" value="<?php echo e(old('seo_author', $seo?->author)); ?>">
            <?php if($errors->has('seo_author')): ?>
                <div class="invalid-feedback">
                    <?php echo e($errors->first('seo_author')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="seo_description">SEO Description</label>
            <textarea class="form-control <?php echo e($errors->has('seo_description') ? 'is-invalid' : ''); ?>" name="seo_description"
                id="seo_description" rows="4"><?php echo e(old('seo_description', $seo?->description)); ?></textarea>
            <?php if($errors->has('seo_description')): ?>
                <div class="invalid-feedback">
                    <?php echo e($errors->first('seo_description')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="seo_robots">SEO Robots</label>
            <input class="form-control <?php echo e($errors->has('seo_robots') ? 'is-invalid' : ''); ?>" type="text"
                name="seo_robots" id="seo_robots" value="<?php echo e(old('seo_robots', $seo?->robots)); ?>"
                placeholder="index,follow">
            <?php if($errors->has('seo_robots')): ?>
                <div class="invalid-feedback">
                    <?php echo e($errors->first('seo_robots')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="seo_canonical_url">Canonical URL</label>
            <input class="form-control <?php echo e($errors->has('seo_canonical_url') ? 'is-invalid' : ''); ?>" type="url"
                name="seo_canonical_url" id="seo_canonical_url"
                value="<?php echo e(old('seo_canonical_url', $seo?->canonical_url)); ?>">
            <?php if($errors->has('seo_canonical_url')): ?>
                <div class="invalid-feedback">
                    <?php echo e($errors->first('seo_canonical_url')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="seo_image">SEO Image</label>
            <?php if($useBlogUploader ?? false): ?>
                <?php echo $__env->make('admin.blog.partials.image-upload', [
                    'uploadName' => 'seo_image', 'uploadId' => 'seo_image', 'uploadLabel' => 'SEO Image',
                    'uploadImage' => $seo?->image, 'uploadRequired' => false,
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php else: ?>
            <input class="form-control <?php echo e($errors->has('seo_image') ? 'is-invalid' : ''); ?>" type="file"
                name="seo_image" id="seo_image" accept="image/*">
            <?php endif; ?>
            <?php if($errors->has('seo_image')): ?>
                <div class="invalid-feedback d-block">
                    <?php echo e($errors->first('seo_image')); ?>

                </div>
            <?php endif; ?>
            <small class="form-text text-muted"><?php echo e($seoImageHelperText); ?></small>
            <?php if(! empty($seo?->image)): ?>
                <small class="d-block mt-2">
                    Current SEO image:
                    <a href="<?php echo e(asset($seo->image)); ?>" target="_blank"><?php echo e($seo->image); ?></a>
                </small>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/blog/partials/seo-fields.blade.php ENDPATH**/ ?>