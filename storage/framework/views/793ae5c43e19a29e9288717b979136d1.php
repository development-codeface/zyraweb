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
                <?php echo e(trans('global.create')); ?> <?php echo e(trans('cruds.insurance.title_singular')); ?> </p>
        </div>

        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success fade show room-success-alert" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'bannerSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#bannerSection" role="tab">
                            Room 1
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'Section' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#Section" role="tab">
                            Room 2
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
                                    <form method="POST" action="<?php echo e(route('admin.rooms.store')); ?>"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="banner_id" value="<?php echo e($edit_banner->id ?? ''); ?>">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="title"><?php echo e(trans('cruds.insurance.fields.title')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="title" placeholder="Enter title"
                                                        id="title"
                                                        value="<?php echo e(old('title', $edit_banner->title ?? '')); ?>">
                                                    <?php if($errors->has('title')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('title')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <span
                                                        class="help-block"><?php echo e(trans('cruds.insurance.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="button_text"><?php echo e(trans('cruds.insurance.fields.button_text')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('button_text') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="button_text" id="button_text"
                                                        value="<?php echo e(old('button_text', $edit_banner->button_text ?? '')); ?>"
                                                        placeholder="Enter button text">
                                                    <?php if($errors->has('button_text')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('button_text')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <span
                                                        class="help-block"><?php echo e(trans('cruds.insurance.fields.name_helper')); ?></span>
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
                                                        id="description" rows="2"><?php echo e(old('description', $edit_banner->description ?? '')); ?></textarea>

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

                                                        <?php if(isset($edit_banner) && $edit_banner->image): ?>
                                                            <img src="<?php echo e(asset($edit_banner->image)); ?>" id="imagePreview"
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

                        <div class="tab-pane fade <?php echo e($activeTab == 'Section' ? 'show active' : ''); ?>" id="Section"
                            role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Rooms</h1>
                                    <hr>
                                    <div id="section-wrapper">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST" action="<?php echo e(route('admin.rooms.feature.store')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="active_tab" value="Section">
                                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="required" for="section_title">Section Title</label>
                                                            <input type="text" name="section_title" id="section_title"
                                                                value="<?php echo e(old('section_title', $roomSection->title ?? '')); ?>"
                                                                class="form-control <?php echo e($errors->has('section_title') ? 'is-invalid' : ''); ?>"
                                                                placeholder="Enter section title">
                                                            <?php if($errors->has('section_title')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('section_title')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="required" for="section_sub_title">Section Sub Title</label>
                                                            <input type="text" name="section_sub_title" id="section_sub_title"
                                                                value="<?php echo e(old('section_sub_title', $roomSection->sub_title ?? '')); ?>"
                                                                class="form-control <?php echo e($errors->has('section_sub_title') ? 'is-invalid' : ''); ?>"
                                                                placeholder="Enter section sub title">
                                                            <?php if($errors->has('section_sub_title')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('section_sub_title')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="feature-wrapper">
                                                    <?php
                                                        if (old('rooms')) {
                                                            $rows = old('rooms');
                                                        } else {
                                                            $rows =
                                                                isset($edit_rooms) && $edit_rooms->count()
                                                                    ? $edit_rooms
                                                                    : collect([null]);
                                                        }
                                                    ?>
                                                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="feature-row border p-3 mb-3">
                                                            <input type="hidden" name="rooms[<?php echo e($index); ?>][id]"
                                                                value="<?php echo e(is_object($row) ? $row->id : ''); ?>">
                                                            <!-- IMAGE -->
                                                            <div class="row mt-2">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="required">Image</label>

                                                                        <div class="image-box image-trigger">
                                                                            <?php if(is_object($row) && $row->image): ?>
                                                                                <img src="<?php echo e(asset($row->image)); ?>"
                                                                                    class="image-preview"
                                                                                    style="width:200px; display:block;">
                                                                            <?php else: ?>
                                                                                <div class="triangle-placeholder"></div>
                                                                                <img class="image-preview"
                                                                                    style="display:none; width:200px;">
                                                                            <?php endif; ?>
                                                                        </div>

                                                                        <input type="file"
                                                                            name="rooms[<?php echo e($index); ?>][image]"
                                                                            class="d-none image-input <?php echo e($errors->has('rooms.' . $index . '.image') ? 'is-invalid' : ''); ?>">

                                                                        <?php if($errors->has('rooms.' . $index . '.image')): ?>
                                                                            <div class="invalid-feedback">
                                                                                <?php echo e($errors->first('rooms.' . $index . '.image')); ?>

                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- TYPE -->
                                                            <div class="form-group">
                                                                <label class="required">Type</label>
                                                                <input type="text"
                                                                    name="rooms[<?php echo e($index); ?>][type]"
                                                                    value="<?php echo e(old('rooms.' . $index . '.type', is_object($row) ? $row->type : '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('rooms.' . $index . '.type') ? 'is-invalid' : ''); ?>">

                                                                <?php if($errors->has('rooms.' . $index . '.type')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('rooms.' . $index . '.type')); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            <!-- HEADING -->
                                                            <div class="form-group">
                                                                <label class="required">Heading</label>
                                                                <input type="text"
                                                                    name="rooms[<?php echo e($index); ?>][heading]"
                                                                    value="<?php echo e(old('rooms.' . $index . '.heading', is_object($row) ? $row->heading : '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('rooms.' . $index . '.heading') ? 'is-invalid' : ''); ?>">
                                                                <?php if($errors->has('rooms.' . $index . '.heading')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('rooms.' . $index . '.heading')); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            <!-- BEDS -->
                                                            <div class="form-group">
                                                                <label class="required">Beds</label>
                                                                <input type="number"
                                                                    name="rooms[<?php echo e($index); ?>][bed_count]"
                                                                    value="<?php echo e(old('rooms.' . $index . '.bed_count', is_object($row) ? $row->bed_count : '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('rooms.' . $index . '.bed_count') ? 'is-invalid' : ''); ?>">
                                                                <?php if($errors->has('rooms.' . $index . '.bed_count')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('rooms.' . $index . '.bed_count')); ?>

                                                                    </div>
                                                                <?php endif; ?>

                                                            </div>

                                                            <!-- FEATURES (SpecRooms) -->
                                                            <div class="form-group">

                                                                <?php
                                                                    if (old('rooms.' . $index . '.features')) {
                                                                        $features = old(
                                                                            'rooms.' . $index . '.features',
                                                                        );
                                                                    } else {
                                                                        $features =
                                                                            is_object($row) && $row->specRooms->count()
                                                                                ? $row->specRooms
                                                                                : [''];
                                                                    }
                                                                ?>

                                                                <div class="features-wrapper">
                                                                    <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fIndex => $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <input type="hidden"
                                                                            name="rooms[<?php echo e($index); ?>][feature_ids][]"
                                                                            value="<?php echo e(is_object($feature) ? $feature->id : ''); ?>">

                                                                        <div class="d-flex mb-2 feature-item">
                                                                            <label class="required">Feature</label>
                                                                            <input type="text"
                                                                                name="rooms[<?php echo e($index); ?>][features][]"
                                                                                value="<?php echo e(is_object($feature) ? $feature->features : $feature); ?>"
                                                                                class="form-control <?php echo e($errors->has('rooms.' . $index . '.features.' . $fIndex) ? 'is-invalid' : ''); ?>">
                                                                            <?php if($errors->has('rooms.' . $index . '.features.' . $fIndex)): ?>
                                                                                <div class="invalid-feedback">
                                                                                    <?php echo e($errors->first('rooms.' . $index . '.features.' . $fIndex)); ?>

                                                                                </div>
                                                                            <?php endif; ?>
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm remove-feature ms-2">X</button>

                                                                        </div>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </div>

                                                                <button type="button"
                                                                    class="btn btn-primary btn-sm add-feature mt-2">
                                                                    + Add Feature
                                                                </button>
                                                            </div>

                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                                <button type="button" id="addRow" class="btn btn-primary mb-3">
                                                    + Add Row
                                                </button>
                                                <div class="form-group">
                                                    <button class=" btn btn-success min-w-200 " type="submit">
                                                        <?php echo e(trans('global.save')); ?>

                                                    </button>
                                                </div>
                                            </form>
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
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script>
        const roomSuccessAlert = document.querySelector('.room-success-alert');

        if (roomSuccessAlert) {
            window.setTimeout(function() {
                roomSuccessAlert.classList.remove('show');

                window.setTimeout(function() {
                    roomSuccessAlert.remove();
                }, 150);
            }, 2000);
        }

        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });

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




        document.addEventListener('click', function(e) {

            if (e.target.closest('.image-trigger')) {

                let box = e.target.closest('.image-trigger');
                let row = box.closest('.feature-row');
                let input = row.querySelector('.image-input');

                if (input) {
                    input.click();
                }
            }

        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }
        });

        document.addEventListener('change', function(e) {

            if (e.target.classList.contains('image-input')) {

                let input = e.target;

                if (!input.files || !input.files[0]) return;

                let row = input.closest('.feature-row');
                let preview = row.querySelector('.image-preview');

                let reader = new FileReader();

                reader.onload = function(event) {
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(input.files[0]);
            }

        });

        let index = document.querySelectorAll('.feature-row').length;

        document.getElementById('addRow').addEventListener('click', function() {

            let wrapper = document.getElementById('feature-wrapper');

            let html = `
    <div class="feature-row border p-3 mb-3">

           <div class="row mt-2">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="required">Image</label>

                    <div class="image-box image-trigger" style="cursor:pointer;">
                        <div class="triangle-placeholder"></div>
                        <img class="image-preview" style="display:none; width:200px;">
                    </div>

                    <input type="file"
                        name="rooms[${index}][image]"
                        accept="image/*"
                        class="d-none image-input">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Type</label>
            <input type="text" name="rooms[${index}][type]" class="form-control">
        </div>

        <div class="form-group">
            <label>Heading</label>
            <input type="text" name="rooms[${index}][heading]" class="form-control">
        </div>

        <div class="form-group">
            <label>Beds</label>
            <input type="number" name="rooms[${index}][bed_count]" class="form-control">
        </div>

        <div class="features-wrapper">
            <div class="d-flex mb-2 feature-item">
                  <input type="text" name="rooms[${index}][feature_ids][]" value="">
                <label class="required">Feature</label>
                <input type="text" name="rooms[${index}][features][]" class="form-control">
                <button type="button" class="btn btn-danger btn-sm remove-feature ms-2">X</button>
            </div>
        </div>

        <button type="button" class="btn btn-primary btn-sm add-feature mt-2">+ Add Feature</button>

    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
            index++;
        });


        // add/remove feature
        document.addEventListener('click', function(e) {

            if (e.target.classList.contains('add-feature')) {

                let row = e.target.closest('.feature-row');
                let idx = Array.from(document.querySelectorAll('.feature-row')).indexOf(row);

                row.querySelector('.features-wrapper').insertAdjacentHTML('beforeend', `
            <div class="d-flex mb-2 feature-item">
                  <input type="hidden" name="rooms[${idx}][feature_ids][]" value="">
                  <label class="required">Feature</label>
                <input type="text" name="rooms[${idx}][features][]" class="form-control">
                <button type="button" class="btn btn-danger btn-sm remove-feature ms-2">X</button>
            </div>
        `);
            }

            if (e.target.classList.contains('remove-feature')) {
                e.target.parentElement.remove();
            }

        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/rooms/create.blade.php ENDPATH**/ ?>