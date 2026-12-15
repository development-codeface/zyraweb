<?php
    $uploadImage = $uploadImage ?? null;
    $uploadRequired = $uploadRequired ?? false;
?>
<div class="blog-upload" data-blog-upload>
    <button type="button" class="image-box" data-blog-upload-trigger aria-label="<?php echo e($uploadLabel); ?>: choose image" aria-controls="<?php echo e($uploadId); ?>">
        <img class="blog-upload-preview" <?php if($uploadImage): ?> src="<?php echo e(asset($uploadImage)); ?>" <?php else: ?> hidden <?php endif; ?> alt="<?php echo e($uploadLabel); ?> preview">
        <span class="blog-upload-empty" <?php if($uploadImage): ?> hidden <?php endif; ?>>
            <span class="triangle-placeholder" aria-hidden="true"></span>
            <span>Click to upload image</span>
        </span>
    </button>
    <input type="file" name="<?php echo e($uploadName); ?>" id="<?php echo e($uploadId); ?>" class="blog-upload-input" accept="image/jpeg,image/png,image/webp" aria-label="<?php echo e($uploadLabel); ?>" <?php if($uploadRequired): echo 'required'; endif; ?>>
    <span class="blog-upload-name" aria-live="polite"><?php echo e($uploadImage ? 'Click the image to replace it.' : 'JPG, PNG or WEBP. Maximum 2 MB.'); ?></span>
    <?php if(isset($removeName)): ?>
        <input type="hidden" name="<?php echo e($removeName); ?>" value="<?php echo e(old(str_replace(['][', '[', ']'], ['.', '.', ''], $removeName), 0)); ?>" data-image-remove-flag>
        <button type="button" class="btn btn-danger btn-sm" data-image-remove <?php if(!$uploadImage): ?> hidden <?php endif; ?> aria-label="Remove <?php echo e($uploadLabel); ?>">&times; Remove Image</button>
    <?php endif; ?>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/blog/partials/image-upload.blade.php ENDPATH**/ ?>