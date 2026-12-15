<?php if(isset($mediaTabs) && $mediaTabs->isNotEmpty()): ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/home-media.css')); ?>">
    <script src="<?php echo e(asset('assets/js/home-media.js')); ?>" defer></script>
    <section class="tj-blog-section section-gap kpu-blogs" id="home-media">
        <div class="container">
            <div class="home-media-tabs" role="tablist" aria-label="Home articles and media">
                <?php $__currentLoopData = $mediaTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="<?php echo e($loop->first ? 'active' : ''); ?>" id="home-media-tab-<?php echo e($tab->id); ?>" role="tab" aria-selected="<?php echo e($loop->first ? 'true' : 'false'); ?>" aria-controls="home-media-panel-<?php echo e($tab->id); ?>" tabindex="<?php echo e($loop->first ? 0 : -1); ?>" data-home-media-tab><?php echo e($tab->name); ?></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__currentLoopData = $mediaTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div id="home-media-panel-<?php echo e($tab->id); ?>" role="tabpanel" aria-labelledby="home-media-tab-<?php echo e($tab->id); ?>" data-home-media-panel <?php if(!$loop->first): ?> hidden <?php endif; ?>>
                    <?php $__currentLoopData = $tab->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="home-media-content-group">
                            <div class="sec-heading">
                                <span class="kpu-section-kicker"><?php echo e($section->subtitle); ?></span>
                                <h2 class="sec-title"><?php echo e($section->title); ?></h2>
                            </div>
                            <div class="row row-gap-4">
                                <?php $__currentLoopData = $section->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="blog-item kpu-blog-item">
                                            <?php if($section->type == 'blog' && $entry->blog): ?>
                                                <?php ($post = $entry->blog); ?>
                                                <?php if($post->category): ?><div class="blog-meta"><span class="categories"><i class="tji-box"></i><span><?php echo e($post->category->name); ?></span></span></div><?php endif; ?>
                                                <?php if($post->image): ?><div class="blog-thumb"><a href="<?php echo e($post->frontendUrl()); ?>"><img src="<?php echo e(asset($post->image)); ?>" alt="<?php echo e($post->title); ?>" loading="lazy"></a></div><?php endif; ?>
                                                <div class="blog-content">
                                                    <?php if($post->published_at): ?><span class="date"><?php echo e($post->published_at->format('d M Y')); ?></span><?php endif; ?>
                                                    <h4 class="title"><a href="<?php echo e($post->frontendUrl()); ?>"><?php echo e($post->title); ?></a></h4>
                                                    <a class="text-btn" href="<?php echo e($post->frontendUrl()); ?>"><span class="btn-text"><span>Read More</span></span><span class="btn-icon"><i class="tji-arrow-right-long"></i></span></a>
                                                </div>
                                            <?php elseif($section->type == 'video' && $entry->video): ?>
                                                <div class="blog-thumb home-media-video"><video controls playsinline preload="metadata" aria-label="<?php echo e($section->title); ?> – video <?php echo e($loop->iteration); ?>" src="<?php echo e(asset($entry->video)); ?>"></video></div>
                                            <?php elseif($section->type == 'news'): ?>
                                                <?php if($entry->image): ?><div class="blog-thumb"><a href="<?php echo e($entry->url); ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo e(asset($entry->image)); ?>" alt="<?php echo e($entry->title); ?>" loading="lazy"></a></div><?php endif; ?>
                                                <div class="blog-content">
                                                    <?php if($entry->published_at): ?><span class="date"><?php echo e($entry->published_at->format('d M Y')); ?></span><?php endif; ?>
                                                    <h4 class="title"><a href="<?php echo e($entry->url); ?>" target="_blank" rel="noopener noreferrer"><?php echo e($entry->title); ?></a></h4>
                                                    <a class="text-btn" href="<?php echo e($entry->url); ?>" target="_blank" rel="noopener noreferrer"><span class="btn-text"><span>Read More</span></span><span class="btn-icon"><i class="tji-arrow-right-long"></i></span></a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
<?php endif; ?>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/home-media.blade.php ENDPATH**/ ?>