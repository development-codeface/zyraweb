<?php ($prefix = 'sections[' . $index . '][variants][' . $type . '][items][' . $key . ']'); ?>
<div class="home-media-item" data-media-item data-index="<?php echo e($key); ?>">
    <input type="hidden" name="<?php echo e($prefix); ?>[id]" value="<?php echo e($item['id'] ?? ''); ?>">
    <?php if($type == 'blog'): ?>
        <div class="form-group"><label for="media-<?php echo e($index); ?>-<?php echo e($key); ?>-blog">Select Blog <span class="text-danger">*</span></label>
            <select class="form-control" id="media-<?php echo e($index); ?>-<?php echo e($key); ?>-blog" name="<?php echo e($prefix); ?>[blog_id]" required>
                <option value="">Select a blog</option>
                <?php $__currentLoopData = $mediaBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($post->id); ?>" <?php if(($item['blog_id'] ?? '') == $post->id): echo 'selected'; endif; ?>><?php echo e($post->title); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    <?php elseif($type == 'video'): ?>
        <div class="form-group" data-media-upload>
            <label for="media-<?php echo e($index); ?>-<?php echo e($key); ?>-video">Upload Video</label>
            <video controls preload="metadata" data-media-preview <?php if(empty($item['video'])): ?> hidden <?php else: ?> src="<?php echo e(asset($item['video'])); ?>" <?php endif; ?>></video>
            <input class="form-control" type="file" accept="video/mp4,video/webm,video/quicktime" id="media-<?php echo e($index); ?>-<?php echo e($key); ?>-video" name="<?php echo e($prefix); ?>[video]" data-media-file>
            <input type="hidden" name="<?php echo e($prefix); ?>[remove_video]" value="0" data-media-remove-flag>
            <button type="button" class="btn btn-danger btn-sm" data-media-remove-file <?php if(empty($item['video'])): ?> hidden <?php endif; ?>>Remove Video</button>
            <small class="form-text">MP4, WEBM or MOV. Maximum 100 MB, subject to the server upload limit. Choose the file again if validation fails.</small>
        </div>
    <?php else: ?>
        <div class="home-media-grid">
            <div class="form-group"><label for="media-<?php echo e($index); ?>-<?php echo e($key); ?>-title">News Title <span class="text-danger">*</span></label><input class="form-control" id="media-<?php echo e($index); ?>-<?php echo e($key); ?>-title" name="<?php echo e($prefix); ?>[title]" value="<?php echo e($item['title'] ?? ''); ?>" maxlength="255" required></div>
            <div class="form-group"><label for="media-<?php echo e($index); ?>-<?php echo e($key); ?>-url">News Link <span class="text-danger">*</span></label><input type="url" class="form-control" id="media-<?php echo e($index); ?>-<?php echo e($key); ?>-url" name="<?php echo e($prefix); ?>[url]" value="<?php echo e($item['url'] ?? ''); ?>" required></div>
            <div class="form-group"><label for="media-<?php echo e($index); ?>-<?php echo e($key); ?>-date">Published Date</label><input type="date" class="form-control" id="media-<?php echo e($index); ?>-<?php echo e($key); ?>-date" name="<?php echo e($prefix); ?>[published_at]" value="<?php echo e(isset($item['published_at']) ? substr($item['published_at'], 0, 10) : ''); ?>"></div>
            <div class="form-group" data-media-upload>
                <label for="media-<?php echo e($index); ?>-<?php echo e($key); ?>-image">News Image</label>
                <label class="home-media-image-tile" for="media-<?php echo e($index); ?>-<?php echo e($key); ?>-image"><img alt="News image preview" data-media-preview <?php if(empty($item['image'])): ?> hidden <?php else: ?> src="<?php echo e(asset($item['image'])); ?>" <?php endif; ?>><span data-media-placeholder <?php if(!empty($item['image'])): ?> hidden <?php endif; ?>>+ Choose Image</span></label>
                <input type="file" class="form-control" accept="image/jpeg,image/png,image/webp" id="media-<?php echo e($index); ?>-<?php echo e($key); ?>-image" name="<?php echo e($prefix); ?>[image]" data-media-file>
                <input type="hidden" name="<?php echo e($prefix); ?>[remove_image]" value="<?php echo e($item['remove_image'] ?? 0); ?>" data-media-remove-flag>
                <button type="button" class="btn btn-danger btn-sm" data-media-remove-file <?php if(empty($item['image'])): ?> hidden <?php endif; ?>>Remove Image</button>
                <small class="form-text">JPG, PNG or WEBP. Maximum 2 MB.</small>
            </div>
        </div>
    <?php endif; ?>
    <button type="button" class="btn btn-danger btn-sm" data-media-remove-item>Remove Row</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/home/media-item-row.blade.php ENDPATH**/ ?>