<?php
    $tabs = $productSection ? $productSection->items->where('type', \App\Models\SpacialityProductSectionItem::TYPE_TAB)->values() : collect();
?>
<?php if($productSection && ($productSection->title || $productSection->intro_text || $tabs->isNotEmpty())): ?>
    <section class="tj-product-area section-gap kpu-scroll-target" id="who-we-are">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 text-left">
                        <h2 class="sec-title title-anim"><?php echo e($productSection->title); ?></h2>
                        <p class="desc"><?php echo nl2br(e($productSection->intro_text ?? '')); ?></p>
                    </div>
                    <?php if($tabs->isNotEmpty()): ?>
                        <div class="tj-product-details-bottom ">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="tj-product-details-tab-nav tj-tab">
                                        <nav>
                                            <div class="nav nav-tabs p-relative tj-product-tab" id="navPresentationTab" role="tablist">
                                                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <button class="nav-link description_tab <?php echo e($loop->first ? 'active' : ''); ?>" id="speciality-tab-<?php echo e($tab->id); ?>"
                                                        data-bs-toggle="tab" data-bs-target="#speciality-panel-<?php echo e($tab->id); ?>" type="button"
                                                        role="tab" aria-controls="speciality-panel-<?php echo e($tab->id); ?>" aria-selected="<?php echo e($loop->first ? 'true' : 'false'); ?>"
                                                        tabindex="<?php echo e($loop->first ? 0 : -1); ?>"><?php echo e($tab->label); ?></button>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </nav>
                                        <div class="tab-content" id="navPresentationTabContent">
                                            <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="tab-pane fade <?php echo e($loop->first ? 'active show' : ''); ?>" id="speciality-panel-<?php echo e($tab->id); ?>"
                                                    role="tabpanel" aria-labelledby="speciality-tab-<?php echo e($tab->id); ?>">
                                                    <div class="tj-product-details-description "><?php echo $tab->value; ?></div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/spaciality/partials/tabs-section.blade.php ENDPATH**/ ?>