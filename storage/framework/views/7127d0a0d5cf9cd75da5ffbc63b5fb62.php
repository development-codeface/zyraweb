<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                <?php echo e(trans('global.create')); ?> <?php echo e(trans('cruds.cms.pages')); ?> </p>
        </div>

        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.pages.store')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="required" for="title"><?php echo e(trans('cruds.cms.fields.title')); ?></label>
                            <input class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>" type="text"
                                name="title" placeholder="Enter title" id="title" value="<?php echo e(old('title', '')); ?>">
                            <?php if($errors->has('title')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('title')); ?>

                                </div>
                            <?php endif; ?>
                            <span class="help-block"><?php echo e(trans('cruds.cms.fields.name_helper')); ?></span>
                        </div>
                    </div>
                </div>

                <hr>
                <h4 class="mb-3">SEO Setup</h4>

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="seo_title">SEO Title</label>
                            <input class="form-control <?php echo e($errors->has('seo_title') ? 'is-invalid' : ''); ?>"
                                type="text" name="seo_title" id="seo_title" value="<?php echo e(old('seo_title')); ?>"
                                placeholder="Enter SEO title">
                            <?php if($errors->has('seo_title')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('seo_title')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="seo_author">SEO Author</label>
                            <input class="form-control <?php echo e($errors->has('seo_author') ? 'is-invalid' : ''); ?>"
                                type="text" name="seo_author" id="seo_author" value="<?php echo e(old('seo_author')); ?>"
                                placeholder="Enter author">
                            <?php if($errors->has('seo_author')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('seo_author')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="seo_description">SEO Description</label>
                            <textarea class="form-control <?php echo e($errors->has('seo_description') ? 'is-invalid' : ''); ?>" name="seo_description"
                                id="seo_description" rows="4" placeholder="Enter SEO description"><?php echo e(old('seo_description')); ?></textarea>
                            <?php if($errors->has('seo_description')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('seo_description')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="seo_robots">SEO Robots</label>
                            <select class="form-control <?php echo e($errors->has('seo_robots') ? 'is-invalid' : ''); ?>"
                                name="seo_robots" id="seo_robots">
                                <option value="">Select robots</option>
                                <option value="index,follow" <?php echo e(old('seo_robots') == 'index,follow' ? 'selected' : ''); ?>>
                                    index,follow
                                </option>
                                <option value="index,nofollow" <?php echo e(old('seo_robots') == 'index,nofollow' ? 'selected' : ''); ?>>
                                    index,nofollow
                                </option>
                                <option value="noindex,follow" <?php echo e(old('seo_robots') == 'noindex,follow' ? 'selected' : ''); ?>>
                                    noindex,follow
                                </option>
                                <option value="noindex,nofollow" <?php echo e(old('seo_robots') == 'noindex,nofollow' ? 'selected' : ''); ?>>
                                    noindex,nofollow
                                </option>
                            </select>
                            <?php if($errors->has('seo_robots')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('seo_robots')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="seo_canonical_url">Canonical URL</label>
                            <input class="form-control <?php echo e($errors->has('seo_canonical_url') ? 'is-invalid' : ''); ?>"
                                type="url" name="seo_canonical_url" id="seo_canonical_url"
                                value="<?php echo e(old('seo_canonical_url')); ?>" placeholder="https://example.com/page">
                            <?php if($errors->has('seo_canonical_url')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('seo_canonical_url')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="seo_image">SEO Image</label>
                            <input class="form-control <?php echo e($errors->has('seo_image') ? 'is-invalid' : ''); ?>"
                                type="file" name="seo_image" id="seo_image" accept="image/*">
                            <?php if($errors->has('seo_image')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('seo_image')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button class=" btn btn-success min-w-200 " type="submit">
                        <?php echo e(trans('global.save')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/pages/create.blade.php ENDPATH**/ ?>