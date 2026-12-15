<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('frondend.blog.styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="top-space-15"></div>
    <section class="tj-blog-section blog-single-page section-gap" id="kpu-blog-detail">
        <div class="container">
            <div class="row row-gap-5">
                <?php if($blogPost->sections->isNotEmpty()): ?>
                    <div class="col-lg-4 order-lg-1">
                        <div class="tj-main-sidebar tj-toc-sidebar-wrap">
                            <nav class="tj-sidebar-widget tj-toc-sidebar" aria-label="Table of contents">
                                <h4 class="widget-title"><?php echo e($blogPost->sidebar_title ?: 'Table of Content'); ?></h4>
                                <ul>
                                    <?php $__currentLoopData = $blogPost->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><a href="#<?php echo e($section->anchor_id); ?>"><?php echo e($section->toc_label ?: $section->heading); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </nav>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="<?php echo e($blogPost->sections->isNotEmpty() ? 'col-lg-8 order-lg-2' : 'col-lg-12'); ?>">
                    <article class="post-details-wrapper">
                        <h1 class="title"><?php echo e($blogPost->heading ?: $blogPost->title); ?></h1>
                        <?php if($blogPost->content): ?><div class="article-intro-description"><?php echo $blogPost->content; ?></div><?php endif; ?>
                        <div class="blog-meta article-details-meta">
                            <?php if($blogPost->published_at): ?><span>Published on <?php echo e($blogPost->published_at->format('F j, Y')); ?></span><?php endif; ?>
                            <?php if($blogPost->last_updated_at): ?><span>Last Updated on <?php echo e($blogPost->last_updated_at->format('F j, Y')); ?></span><?php endif; ?>
                            <?php if($blogPost->read_time): ?><span><?php echo e($blogPost->read_time); ?></span><?php endif; ?>
                        </div>
                        <?php if($blogPost->article_image || $blogPost->image): ?>
                            <div class="blog-images"><img src="<?php echo e(asset($blogPost->article_image ?: $blogPost->image)); ?>" alt="<?php echo e($blogPost->heading ?: $blogPost->title); ?>"></div>
                        <?php endif; ?>
                        <div class="blog-text">
                            <?php $__currentLoopData = $blogPost->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <section id="<?php echo e($section->anchor_id); ?>" class="kpu-blog-content-section">
                                    <h3><?php echo e($section->heading); ?></h3>
                                    <?php if($section->content): ?><?php echo $section->content; ?><?php endif; ?>
                                    <?php if($section->image): ?><div class="blog-images"><img src="<?php echo e(asset($section->image)); ?>" alt="<?php echo e($section->heading); ?>" loading="lazy"></div><?php endif; ?>
                                </section>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <?php echo $__env->make('frondend.blog.toc-script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/blog/show.blade.php ENDPATH**/ ?>