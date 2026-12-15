<?php
    $additionalInformationItems = $productSection
        ? $productSection->items
            ->where('type', \App\Models\SpacialityProductSectionItem::TYPE_ADDITIONAL_INFORMATION)
            ->values()
        : collect();
    $reviewItems = $productSection
        ? $productSection->items
            ->where('type', \App\Models\SpacialityProductSectionItem::TYPE_REVIEW)
            ->values()
        : collect();
    $descriptionText = trim((string) ($productSection->description_content ?? ''));
    $descriptionParagraphs = collect(
        preg_split("/(?:\r\n){2,}|\n{2,}|\r{2,}/", $descriptionText) ?: []
    )
        ->map(fn($paragraph) => trim($paragraph))
        ->filter();

    if ($descriptionParagraphs->isEmpty() && $descriptionText !== '') {
        $descriptionParagraphs = collect([$descriptionText]);
    }
?>

<?php if(
    $productSection &&
        ($productSection->title ||
            $productSection->intro_text ||
            $descriptionParagraphs->isNotEmpty() ||
            $additionalInformationItems->isNotEmpty() ||
            $reviewItems->isNotEmpty())): ?>
    <section class="tj-product-area section-gap kpu-scroll-target" id="who-we-are">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 text-left">
                        <h2 class="sec-title title-anim"><?php echo e($productSection->title); ?></h2>
                        <p class="desc"><?php echo nl2br(e($productSection->intro_text ?? '')); ?></p>
                    </div>

                    <div class="tj-product-details-bottom ">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="tj-product-details-tab-nav tj-tab">
                                    <nav>
                                        <div class="nav nav-tabs p-relative tj-product-tab" id="navPresentationTab"
                                            role="tablist">
                                            <button class="nav-link description_tab active" id="nav-desc-tab-description"
                                                data-bs-toggle="tab" data-bs-target="#nav-desc-description" type="button"
                                                role="tab" aria-controls="nav-desc-description"
                                                aria-selected="true">Description
                                            </button>
                                            <button class="nav-link additional_information_tab"
                                                id="nav-desc-tab-additional_information" data-bs-toggle="tab"
                                                data-bs-target="#nav-desc-additional_information" type="button" role="tab"
                                                aria-controls="nav-desc-additional_information" aria-selected="false"
                                                tabindex="-1">Additional information </button>
                                            <button class="nav-link reviews_tab" id="nav-desc-tab-reviews"
                                                data-bs-toggle="tab" data-bs-target="#nav-desc-reviews" type="button"
                                                role="tab" aria-controls="nav-desc-reviews" aria-selected="false"
                                                tabindex="-1">Reviews
                                                (<?php echo e(str_pad((string) $reviewItems->count(), 2, '0', STR_PAD_LEFT)); ?>)
                                            </button>
                                        </div>
                                    </nav>
                                    <div class="tab-content" id="navPresentationTabContent">
                                        <div class="tab-pane fade active show" id="nav-desc-description" role="tabpanel"
                                            aria-labelledby="nav-desc-tab-description">
                                            <div class="tj-product-details-description ">
                                                <?php $__currentLoopData = $descriptionParagraphs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <p><?php echo nl2br(e($paragraph)); ?></p>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="nav-desc-additional_information" role="tabpanel"
                                            aria-labelledby="nav-desc-tab-additional_information">
                                            <div class="tj-product-details-description">
                                                <table>
                                                    <tbody>
                                                        <?php $__currentLoopData = $additionalInformationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <tr>
                                                                <th><?php echo e($item->label); ?></th>
                                                                <td><?php echo e($item->value); ?></td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="nav-desc-reviews" role="tabpanel"
                                            aria-labelledby="nav-desc-tab-reviews">
                                            <div class="tj-product-details-description">
                                                <div class="reviews-area">
                                                    <div class="comments-area">
                                                        <h3 class="d-none mb-30">
                                                            <?php echo e($reviewItems->count()); ?> review<?php echo e($reviewItems->count() === 1 ? '' : 's'); ?>

                                                            for <span><?php echo e($departmentName); ?></span>
                                                        </h3>

                                                        <ol class="commentlist">
                                                            <?php $__currentLoopData = $reviewItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <li class="review">
                                                                    <div class="comment_container">
                                                                        <div class="comment-text">
                                                                            <div class="description">
                                                                                <p><?php echo nl2br(e($item->value)); ?></p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </ol>
                                                    </div>

                                                    <div class="clear"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/spaciality/partials/product-section.blade.php ENDPATH**/ ?>