<?php if(isset($countups) && $countups->isNotEmpty()): ?>
    <div class="row">
        <div class="col-12">
            <div class="countup-wrap">
                <?php $__currentLoopData = $countups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $rawValue = trim((string) ($item->value ?? ''));
                        preg_match('/^-?\d+(?:\.\d+)?/', $rawValue, $numberMatch);
                        $numericValue = $numberMatch[0] ?? null;
                        $suffix = $numericValue !== null ? trim(substr($rawValue, strlen($numericValue))) : '';
                    ?>
                    <div class="countup-item">
                        <div class="inline-content">
                            <?php if($numericValue !== null): ?>
                                <span class="odometer countup-number" data-count="<?php echo e($numericValue); ?>">0</span>
                                <?php if($suffix !== ''): ?>
                                    <span class="count-plus"><?php echo e($suffix); ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="count-plus"><?php echo e($rawValue); ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="count-text"><?php echo e($item->label); ?></span>
                        <?php if (! ($loop->last)): ?>
                            <span class="count-separator" data-bg-image="assets/images/shape/separator.svg"></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
<?php endif; ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/partials/countup-items.blade.php ENDPATH**/ ?>