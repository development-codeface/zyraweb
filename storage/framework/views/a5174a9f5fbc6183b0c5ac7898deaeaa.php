<?php $__env->startSection('content'); ?>
    <?php
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));
    ?>
    <style>
        .image-box {
            width: 180px;
            height: 220px;
            border: 1px dashed #c7c7c7;
            cursor: pointer;
            position: relative;
            background: #fafafa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }

        .triangle-placeholder {
            width: 0;
            height: 0;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-bottom: 40px solid #b5b5b5;
        }

        .image-box img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }

        #aboutMenu {
            position: sticky;
            top: 20px;
            /* distance from top */
        }

        .col-md-3 {
            align-self: flex-start;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                Hospital OT </p>
        </div>

        <div class="card-body">
            <?php if(session('success')): ?>
                <div id="hospitalOtSuccessAlert" class="alert alert-success fade show" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'bannerSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#bannerSection" role="tab">
                            banner
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'operationSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#operationSection" role="tab">
                            operation
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'tabsSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#tabsSection" role="tab">
                            tabs section
                        </a>

                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <!-- ================= Banner Section ================= -->
                        <div class="tab-pane fade <?php echo e($activeTab == 'bannerSection' ? 'show active' : ''); ?>"
                            id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="<?php echo e(route('admin.hospital-ot.banner.store')); ?>"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <input type="hidden" name="banner_id" value="<?php echo e($banner->id ?? ''); ?>">
                                        <?php echo csrf_field(); ?>

                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="title"><?php echo e(trans('cruds.icu.fields.title')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="title" placeholder="Enter title"
                                                        id="title" value="<?php echo e(old('title', $banner->title ?? '')); ?>">
                                                    <?php if($errors->has('title')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('title')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <span
                                                        class="help-block"><?php echo e(trans('cruds.icu.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="button_text"><?php echo e(trans('cruds.icu.fields.button_text')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('button_text') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="button_text" id="button_text"
                                                        value="<?php echo e(old('button_text', $banner->button_text ?? '')); ?>"
                                                        placeholder="Enter button text">
                                                    <?php if($errors->has('button_text')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('button_text')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <span
                                                        class="help-block"><?php echo e(trans('cruds.icu.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required" for="description">
                                                        <?php echo e(trans('cruds.icu.fields.description')); ?>

                                                    </label>

                                                    <textarea class="form-control <?php echo e($errors->has('description') ? 'is-invalid' : ''); ?>" name="description"
                                                        id="description" rows="2"><?php echo e(old('description', $banner->description ?? '')); ?></textarea>

                                                    <?php if($errors->has('description')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('description')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required">Image</label>
                                                    <div class="image-box"
                                                        onclick="document.getElementById('image').click();">
                                                        <?php if(isset($banner) && $banner->image): ?>
                                                            <img src="<?php echo e(asset($banner->image)); ?>" id="imagePreview"
                                                                style="width:100%; display:block;">
                                                        <?php else: ?>
                                                            <div class="triangle-placeholder" id="trianglePlaceholder">
                                                            </div>
                                                            <img id="imagePreview" style="display:none;">
                                                        <?php endif; ?>
                                                    </div>
                                                    <input type="file" name="image" id="image" accept="image/*"
                                                        class="d-none <?php echo e($errors->has('image') ? 'is-invalid' : ''); ?>"
                                                        onchange="previewImage(this)">

                                                    <?php if($errors->has('image')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('image')); ?>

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
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab == 'countupSection' ? 'show active' : ''); ?>"
                            id="countupSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <?php echo $__env->make('admin.partials.countup-section', [
                                        'formAction' => route('admin.hospital-ot.countup.store'),
                                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>
                        </div>
                        
                        

                        <div class="tab-pane fade <?php echo e($activeTab == 'tabsSection' ? 'show active' : ''); ?>"
                            id="tabsSection" role="tabpanel">
                            <h1 class="mb-3">Tabs Section</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-ot.tabs.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="tabsSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">

                                <div class="form-group">
                                    <label class="required">Section Title</label>
                                    <input type="text" name="section_title"
                                        value="<?php echo e(old('section_title', $tabSection->title ?? '')); ?>"
                                        class="form-control <?php $__errorArgs = ['section_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="Enter tabs section title">
                                    <?php $__errorArgs = ['section_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div id="ot-tabs-wrapper">
                                    <?php
                                        $tabRows = old(
                                            'tabs',
                                            $tabs
                                                ->map(
                                                    fn($tab) => [
                                                        'id' => $tab->id,
                                                        'heading' => $tab->heading,
                                                        'content' => $tab->content,
                                                    ],
                                                )
                                                ->values()
                                                ->all(),
                                        );

                                        if (empty($tabRows)) {
                                            $tabRows = [['id' => '', 'heading' => '', 'content' => '']];
                                        }
                                    ?>

                                    <?php $__currentLoopData = $tabRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="ot-tab-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="tabs[<?php echo e($index); ?>][id]"
                                                value="<?php echo e($tab['id'] ?? ''); ?>">

                                            <div class="form-group">
                                                <label class="required">Tab Heading</label>
                                                <input type="text" name="tabs[<?php echo e($index); ?>][heading]"
                                                    value="<?php echo e($tab['heading'] ?? ''); ?>"
                                                    class="form-control <?php $__errorArgs = ["tabs.$index.heading"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    placeholder="Enter tab heading">
                                                <?php $__errorArgs = ["tabs.$index.heading"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <div class="form-group mt-2">
                                                <label class="required">Tab Content</label>
                                                <textarea name="tabs[<?php echo e($index); ?>][content]" rows="8"
                                                    class="form-control ot-tab-editor <?php $__errorArgs = ["tabs.$index.content"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e($tab['content'] ?? ''); ?></textarea>
                                                <?php $__errorArgs = ["tabs.$index.content"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <button type="button"
                                                class="btn btn-danger btn-sm mt-2 remove-ot-tab">Remove</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <button type="button" id="addOtTab" class="btn btn-primary mb-3">+ Add Tab</button>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade <?php echo e($activeTab == 'operationSection' ? 'show active' : ''); ?>"
                            id="operationSection" role="tabpanel">
                            <h1 class="mb-3">Operation Section</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-ot.operation.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="operationSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Title</label>
                                            <input type="text" name="title"
                                                value="<?php echo e(old('title', $operation->title ?? '')); ?>"
                                                class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                placeholder="Enter operation section title">
                                            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Description</label>
                                            <textarea name="description" rows="3" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                placeholder="Enter operation section description"><?php echo e(old('description', $operation->description ?? '')); ?></textarea>
                                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                </div>

                                <div id="operation-stats-wrapper">
                                    <?php
                                        $operationStats = old(
                                            'stats',
                                            $operation?->stats
                                                ->map(
                                                    fn($stat) => [
                                                        'id' => $stat->id,
                                                        'value' => $stat->value,
                                                        'label' => $stat->label,
                                                    ],
                                                )
                                                ->values()
                                                ->all() ?? [],
                                        );

                                        if (empty($operationStats)) {
                                            $operationStats = [['id' => '', 'value' => '', 'label' => '']];
                                        }
                                    ?>

                                    <?php $__currentLoopData = $operationStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="operation-stat-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="stats[<?php echo e($index); ?>][id]"
                                                value="<?php echo e($stat['id'] ?? ''); ?>">

                                            <div class="form-group">
                                                <label class="required">Value</label>
                                                <input type="text" name="stats[<?php echo e($index); ?>][value]"
                                                    value="<?php echo e($stat['value'] ?? ''); ?>"
                                                    class="form-control <?php $__errorArgs = ["stats.$index.value"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    placeholder="Example: 12+">
                                                <?php $__errorArgs = ["stats.$index.value"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <div class="form-group mt-2">
                                                <label class="required">Label</label>
                                                <textarea name="stats[<?php echo e($index); ?>][label]" rows="2"
                                                    class="form-control <?php $__errorArgs = ["stats.$index.label"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter statistic label"><?php echo e($stat['label'] ?? ''); ?></textarea>
                                                <?php $__errorArgs = ["stats.$index.label"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <button type="button"
                                                class="btn btn-danger btn-sm mt-2 remove-operation-stat">Remove</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <button type="button" id="addOperationStat" class="btn btn-primary mb-3">+ Add
                                    Statistic</button>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script>
        const hospitalOtSuccessAlert = document.getElementById('hospitalOtSuccessAlert');

        if (hospitalOtSuccessAlert) {
            window.setTimeout(function() {
                hospitalOtSuccessAlert.classList.remove('show');
                window.setTimeout(function() {
                    hospitalOtSuccessAlert.remove();
                }, 150);
            }, 2000);
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('imagePreview');
                    const triangle = document.getElementById('trianglePlaceholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }


        function previewcontentImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('image-Preview');
                    const triangle = document.getElementById('triangle-Placeholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        // Ã¢Å“â€¦ Open file picker (works for dynamic rows)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.image-trigger')) {
                let row = e.target.closest('.feature-row');
                row.querySelector('.image-input').click();
            }
        });

        const addCountupRowButton = document.getElementById('addCountupRow');

        if (addCountupRowButton) {
            addCountupRowButton.addEventListener('click', function() {
                let wrapper = document.getElementById('countup-wrapper');

                let html = `
    <div class="feature-row border p-3 mb-3 countup-row">
        <input type="hidden" name="countup_id[]" value="">
        <div class="form-group">
            <label>Value</label>
            <input type="text" name="countup_value[]" class="form-control" placeholder="Examples: 93, 20M, 8.5X, 100+">
        </div>
        <div class="form-group mt-2">
            <label>Label</label>
            <input type="text" name="countup_label[]" class="form-control" placeholder="Projects Completed.">
        </div>
        <button type="button"
                class="btn btn-danger btn-sm remove-row mt-2">
            Remove
        </button>
    </div>
    `;

                wrapper.insertAdjacentHTML('beforeend', html);
            });
        }

        const tabsWrapper = document.getElementById('ot-tabs-wrapper');
        const addOtTab = document.getElementById('addOtTab');
        const initializeOtTabEditor = function(textarea) {
            if (!textarea || textarea.dataset.editorInitialized || !window.ClassicEditor) {
                return;
            }

            textarea.dataset.editorInitialized = 'true';
            ClassicEditor.create(textarea).catch(function(error) {
                textarea.dataset.editorInitialized = '';
                console.error(error);
            });
        };

        if (tabsWrapper && addOtTab) {
            tabsWrapper.querySelectorAll('.ot-tab-editor').forEach(initializeOtTabEditor);

            addOtTab.addEventListener('click', function() {
                const indexes = Array.from(tabsWrapper.querySelectorAll('input[name^="tabs["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/tabs\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                tabsWrapper.insertAdjacentHTML('beforeend', `
                    <div class="ot-tab-row feature-row border p-3 mb-3">
                        <input type="hidden" name="tabs[${index}][id]" value="">
                        <div class="form-group">
                            <label class="required">Tab Heading</label>
                            <input type="text" name="tabs[${index}][heading]" class="form-control" placeholder="Enter tab heading">
                        </div>
                        <div class="form-group mt-2">
                            <label class="required">Tab Content</label>
                            <textarea name="tabs[${index}][content]" rows="8" class="form-control ot-tab-editor"></textarea>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-ot-tab">Remove</button>
                    </div>
                `);

                initializeOtTabEditor(tabsWrapper.querySelector(`textarea[name="tabs[${index}][content]"]`));
            });
        }

        const operationStatsWrapper = document.getElementById('operation-stats-wrapper');
        const addOperationStat = document.getElementById('addOperationStat');

        if (operationStatsWrapper && addOperationStat) {
            addOperationStat.addEventListener('click', function() {
                const indexes = Array.from(operationStatsWrapper.querySelectorAll(
                        'input[name^="stats["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/stats\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                operationStatsWrapper.insertAdjacentHTML('beforeend', `
                    <div class="operation-stat-row feature-row border p-3 mb-3">
                        <input type="hidden" name="stats[${index}][id]" value="">
                        <div class="form-group">
                            <label class="required">Value</label>
                            <input type="text" name="stats[${index}][value]" class="form-control" placeholder="Example: 12+">
                        </div>
                        <div class="form-group mt-2">
                            <label class="required">Label</label>
                            <textarea name="stats[${index}][label]" rows="2" class="form-control" placeholder="Enter statistic label"></textarea>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-operation-stat">Remove</button>
                    </div>
                `);
            });
        }


        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }

            const removeOtTab = e.target.closest('.remove-ot-tab');
            if (removeOtTab) {
                removeOtTab.closest('.ot-tab-row').remove();
            }

            const removeOperationStat = e.target.closest('.remove-operation-stat');
            if (removeOperationStat) {
                removeOperationStat.closest('.operation-stat-row').remove();
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/hospital_ot/create.blade.php ENDPATH**/ ?>