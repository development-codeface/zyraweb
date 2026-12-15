<?php $__env->startSection('content'); ?>
    <style>
        .image-box { width: 180px; height: 220px; border: 1px dashed #c7c7c7; cursor: pointer; position: relative; background: #fafafa; display: flex; align-items: center; justify-content: center; border-radius: 6px; }
        .triangle-placeholder { width: 0; height: 0; border-left: 25px solid transparent; border-right: 25px solid transparent; border-bottom: 40px solid #b5b5b5; }
        .image-box img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 6px; }
        #aboutMenu { position: sticky; top: 20px; }
        .col-md-3 { align-self: flex-start; }
    </style>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i><?php echo e(trans('global.create')); ?> <?php echo e(trans('cruds.about.title_singular')); ?></p>
        </div>
        <div class="card-body">
            <?php if(session('success')): ?>
                <div id="pharmacySuccessAlert" class="alert alert-success fade show" role="alert"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <div class="row">
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'bannerSection' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#bannerSection" role="tab">Pharmacy 1</a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'servicesSection' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#servicesSection" role="tab">Pharmacy Services</a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'chooseSection' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#chooseSection" role="tab">Choose</a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <div class="tab-pane fade <?php echo e($activeTab == 'bannerSection' ? 'show active' : ''); ?>" id="bannerSection" role="tabpanel">
                            <div class="row mt-4"><div class="col-md-12">
                                <h1 class="mb-3">Banner Section</h1><hr>
                                <form method="POST" action="<?php echo e(route('admin.pharmacy.banner.store')); ?>" enctype="multipart/form-data">
                                    <input type="hidden" name="active_tab" value="bannerSection">
                                    <input type="hidden" name="banner_id" value="<?php echo e($edit_banner->id ?? ''); ?>">
                                    <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                    <?php echo csrf_field(); ?>
                                    <div class="row">
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required" for="title"><?php echo e(trans('cruds.Pharmacy.fields.title')); ?></label>
                                            <input class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>" type="text" name="title" placeholder="Enter title" id="title" value="<?php echo e(old('title', $edit_banner->title ?? '')); ?>">
                                            <?php if($errors->has('title')): ?><div class="invalid-feedback"><?php echo e($errors->first('title')); ?></div><?php endif; ?>
                                            <span class="help-block"><?php echo e(trans('cruds.Pharmacy.fields.name_helper')); ?></span>
                                        </div></div>
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required" for="button_text"><?php echo e(trans('cruds.Pharmacy.fields.button_text')); ?></label>
                                            <input class="form-control <?php echo e($errors->has('button_text') ? 'is-invalid' : ''); ?>" type="text" name="button_text" id="button_text" value="<?php echo e(old('button_text', $edit_banner->button_text ?? '')); ?>" placeholder="Enter button text">
                                            <?php if($errors->has('button_text')): ?><div class="invalid-feedback"><?php echo e($errors->first('button_text')); ?></div><?php endif; ?>
                                            <span class="help-block"><?php echo e(trans('cruds.about.fields.name_helper')); ?></span>
                                        </div></div>
                                    </div>
                                    <div class="form-group">
                                        <label class="required">Image</label>
                                        <div class="image-box" onclick="document.getElementById('image').click();">
                                            <?php if(isset($edit_banner) && $edit_banner->image): ?>
                                                <img src="<?php echo e(asset($edit_banner->image)); ?>" id="imagePreview" style="width:100%; display:block;">
                                            <?php else: ?>
                                                <div class="triangle-placeholder" id="trianglePlaceholder"></div><img id="imagePreview" style="display:none;">
                                            <?php endif; ?>
                                        </div>
                                        <input type="file" name="image" id="image" accept="image/*" class="d-none <?php echo e($errors->has('image') ? 'is-invalid' : ''); ?>" onchange="previewImage(this)">
                                        <?php if($errors->has('image')): ?><div class="invalid-feedback"><?php echo e($errors->first('image')); ?></div><?php endif; ?>
                                    </div>
                                    <div class="form-group"><button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button></div>
                                </form>
                            </div></div>
                        </div>

                        <div class="tab-pane fade <?php echo e($activeTab == 'servicesSection' ? 'show active' : ''); ?>" id="servicesSection" role="tabpanel">
                            <div class="row mt-4"><div class="col-md-12">
                                <h1 class="mb-3">Pharmacy Services</h1><hr>
                                <form method="POST" action="<?php echo e(route('admin.pharmacy.services.store')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="active_tab" value="servicesSection">
                                    <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                    <div class="row">
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required">Section Title</label>
                                            <input type="text" name="title" value="<?php echo e(old('title', $serviceSection->title ?? '')); ?>" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter section title">
                                            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div></div>
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required">Section Description</label>
                                            <textarea name="description" rows="3" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter section description"><?php echo e(old('description', $serviceSection->description ?? '')); ?></textarea>
                                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div></div>
                                    </div>
                                    <div id="pharmacy-services-wrapper">
                                        <?php
                                            $serviceRows = old('services', $serviceSection?->services->map(fn ($service) => ['id' => $service->id, 'icon' => $service->icon, 'title' => $service->title, 'description' => $service->description])->values()->all() ?? []);
                                            if (empty($serviceRows)) { $serviceRows = [['id' => '', 'icon' => '', 'title' => '', 'description' => '']]; }
                                        ?>
                                        <?php $__currentLoopData = $serviceRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="pharmacy-service-row feature-row border p-3 mb-3">
                                                <input type="hidden" name="services[<?php echo e($index); ?>][id]" value="<?php echo e($service['id'] ?? ''); ?>">
                                                <div class="row">
                                                    <div class="col-md-6"><div class="form-group">
                                                        <label class="required">Icon Class</label>
                                                        <input type="text" name="services[<?php echo e($index); ?>][icon]" value="<?php echo e($service['icon'] ?? ''); ?>" class="form-control <?php $__errorArgs = ["services.$index.icon"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Example: fa-solid fa-prescription-bottle-medical">
                                                        <?php $__errorArgs = ["services.$index.icon"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div></div>
                                                    <div class="col-md-6"><div class="form-group">
                                                        <label class="required">Card Title</label>
                                                        <input type="text" name="services[<?php echo e($index); ?>][title]" value="<?php echo e($service['title'] ?? ''); ?>" class="form-control <?php $__errorArgs = ["services.$index.title"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter card title">
                                                        <?php $__errorArgs = ["services.$index.title"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div></div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="required">Card Description</label>
                                                    <textarea name="services[<?php echo e($index); ?>][description]" rows="3" class="form-control <?php $__errorArgs = ["services.$index.description"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter card description"><?php echo e($service['description'] ?? ''); ?></textarea>
                                                    <?php $__errorArgs = ["services.$index.description"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div>
                                                <button type="button" class="btn btn-danger btn-sm remove-pharmacy-service">Remove</button>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <button type="button" id="addPharmacyService" class="btn btn-primary mb-3">+ Add Service</button>
                                    <div class="form-group"><button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button></div>
                                </form>
                            </div></div>
                        </div>

                        <div class="tab-pane fade <?php echo e($activeTab == 'chooseSection' ? 'show active' : ''); ?>" id="chooseSection" role="tabpanel">
                            <div class="row mt-4"><div class="col-md-12">
                                <h1 class="mb-3">Choose</h1><hr>
                                <form method="POST" action="<?php echo e(route('admin.pharmacy.choose.store')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="active_tab" value="chooseSection">
                                    <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                    <div class="row">
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required">Benefits Title</label>
                                            <input type="text" name="benefits_title" value="<?php echo e(old('benefits_title', $chooseSection->benefits_title ?? '')); ?>" class="form-control <?php $__errorArgs = ['benefits_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter benefits title">
                                            <?php $__errorArgs = ['benefits_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div></div>
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required">Locations Title</label>
                                            <input type="text" name="locations_title" value="<?php echo e(old('locations_title', $chooseSection->locations_title ?? '')); ?>" class="form-control <?php $__errorArgs = ['locations_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter locations title">
                                            <?php $__errorArgs = ['locations_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div></div>
                                    </div>
                                    <h5 class="mt-3">Benefits</h5>
                                    <div id="pharmacy-benefits-wrapper">
                                        <?php
                                            $benefitRows = old('benefits', $chooseSection?->benefits->map(fn ($benefit) => ['id' => $benefit->id, 'label' => $benefit->label])->values()->all() ?? []);
                                            if (empty($benefitRows)) { $benefitRows = [['id' => '', 'label' => '']]; }
                                        ?>
                                        <?php $__currentLoopData = $benefitRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $benefit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="pharmacy-benefit-row feature-row border p-3 mb-3">
                                                <input type="hidden" name="benefits[<?php echo e($index); ?>][id]" value="<?php echo e($benefit['id'] ?? ''); ?>">
                                                <div class="form-group">
                                                    <label class="required">Benefit</label>
                                                    <input type="text" name="benefits[<?php echo e($index); ?>][label]" value="<?php echo e($benefit['label'] ?? ''); ?>" class="form-control <?php $__errorArgs = ["benefits.$index.label"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter benefit">
                                                    <?php $__errorArgs = ["benefits.$index.label"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div>
                                                <button type="button" class="btn btn-danger btn-sm remove-pharmacy-benefit">Remove</button>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <button type="button" id="addPharmacyBenefit" class="btn btn-primary mb-3">+ Add Benefit</button>

                                    <h5 class="mt-3">Pharmacy Locations</h5>
                                    <div id="pharmacy-locations-wrapper">
                                        <?php
                                            $locationRows = old('locations', $chooseSection?->locations->map(fn ($location) => ['id' => $location->id, 'title' => $location->title, 'hours' => $location->hours, 'description' => $location->description])->values()->all() ?? []);
                                            if (empty($locationRows)) { $locationRows = [['id' => '', 'title' => '', 'hours' => '', 'description' => '']]; }
                                        ?>
                                        <?php $__currentLoopData = $locationRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="pharmacy-location-row feature-row border p-3 mb-3">
                                                <input type="hidden" name="locations[<?php echo e($index); ?>][id]" value="<?php echo e($location['id'] ?? ''); ?>">
                                                <div class="row">
                                                    <div class="col-md-6"><div class="form-group">
                                                        <label class="required">Location Title</label>
                                                        <input type="text" name="locations[<?php echo e($index); ?>][title]" value="<?php echo e($location['title'] ?? ''); ?>" class="form-control <?php $__errorArgs = ["locations.$index.title"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter location title">
                                                        <?php $__errorArgs = ["locations.$index.title"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div></div>
                                                    <div class="col-md-6"><div class="form-group">
                                                        <label class="required">Hours</label>
                                                        <input type="text" name="locations[<?php echo e($index); ?>][hours]" value="<?php echo e($location['hours'] ?? ''); ?>" class="form-control <?php $__errorArgs = ["locations.$index.hours"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Example: 24/7">
                                                        <?php $__errorArgs = ["locations.$index.hours"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div></div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="required">Location Description</label>
                                                    <textarea name="locations[<?php echo e($index); ?>][description]" rows="3" class="form-control <?php $__errorArgs = ["locations.$index.description"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter location description"><?php echo e($location['description'] ?? ''); ?></textarea>
                                                    <?php $__errorArgs = ["locations.$index.description"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div>
                                                <button type="button" class="btn btn-danger btn-sm remove-pharmacy-location">Remove</button>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <button type="button" id="addPharmacyLocation" class="btn btn-primary mb-3">+ Add Location</button>
                                    <div class="form-group"><button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button></div>
                                </form>
                            </div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script>
        const pharmacySuccessAlert = document.getElementById('pharmacySuccessAlert');
        if (pharmacySuccessAlert) {
            window.setTimeout(function() {
                pharmacySuccessAlert.classList.remove('show');
                window.setTimeout(function() { pharmacySuccessAlert.remove(); }, 150);
            }, 2000);
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const image = document.getElementById('imagePreview');
                    const triangle = document.getElementById('trianglePlaceholder');
                    image.src = e.target.result;
                    image.style.display = 'block';
                    if (triangle) triangle.style.display = 'none';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        const nextIndex = function(wrapper, collection) {
            const indexes = Array.from(wrapper.querySelectorAll(`input[name^="${collection}["][name$="[id]"]`)).map(function(input) {
                const match = input.name.match(new RegExp(`${collection}\\[(\\d+)\\]`));
                return match ? Number(match[1]) : -1;
            });
            return indexes.length ? Math.max.apply(null, indexes) + 1 : 0;
        };

        const servicesWrapper = document.getElementById('pharmacy-services-wrapper');
        const addPharmacyService = document.getElementById('addPharmacyService');
        if (servicesWrapper && addPharmacyService) {
            addPharmacyService.addEventListener('click', function() {
                const index = nextIndex(servicesWrapper, 'services');
                servicesWrapper.insertAdjacentHTML('beforeend', `<div class="pharmacy-service-row feature-row border p-3 mb-3"><input type="hidden" name="services[${index}][id]" value=""><div class="row"><div class="col-md-6"><div class="form-group"><label class="required">Icon Class</label><input type="text" name="services[${index}][icon]" class="form-control" placeholder="Example: fa-solid fa-prescription-bottle-medical"></div></div><div class="col-md-6"><div class="form-group"><label class="required">Card Title</label><input type="text" name="services[${index}][title]" class="form-control" placeholder="Enter card title"></div></div></div><div class="form-group"><label class="required">Card Description</label><textarea name="services[${index}][description]" rows="3" class="form-control" placeholder="Enter card description"></textarea></div><button type="button" class="btn btn-danger btn-sm remove-pharmacy-service">Remove</button></div>`);
            });
        }

        const benefitsWrapper = document.getElementById('pharmacy-benefits-wrapper');
        const addPharmacyBenefit = document.getElementById('addPharmacyBenefit');
        if (benefitsWrapper && addPharmacyBenefit) {
            addPharmacyBenefit.addEventListener('click', function() {
                const index = nextIndex(benefitsWrapper, 'benefits');
                benefitsWrapper.insertAdjacentHTML('beforeend', `<div class="pharmacy-benefit-row feature-row border p-3 mb-3"><input type="hidden" name="benefits[${index}][id]" value=""><div class="form-group"><label class="required">Benefit</label><input type="text" name="benefits[${index}][label]" class="form-control" placeholder="Enter benefit"></div><button type="button" class="btn btn-danger btn-sm remove-pharmacy-benefit">Remove</button></div>`);
            });
        }

        const locationsWrapper = document.getElementById('pharmacy-locations-wrapper');
        const addPharmacyLocation = document.getElementById('addPharmacyLocation');
        if (locationsWrapper && addPharmacyLocation) {
            addPharmacyLocation.addEventListener('click', function() {
                const index = nextIndex(locationsWrapper, 'locations');
                locationsWrapper.insertAdjacentHTML('beforeend', `<div class="pharmacy-location-row feature-row border p-3 mb-3"><input type="hidden" name="locations[${index}][id]" value=""><div class="row"><div class="col-md-6"><div class="form-group"><label class="required">Location Title</label><input type="text" name="locations[${index}][title]" class="form-control" placeholder="Enter location title"></div></div><div class="col-md-6"><div class="form-group"><label class="required">Hours</label><input type="text" name="locations[${index}][hours]" class="form-control" placeholder="Example: 24/7"></div></div></div><div class="form-group"><label class="required">Location Description</label><textarea name="locations[${index}][description]" rows="3" class="form-control" placeholder="Enter location description"></textarea></div><button type="button" class="btn btn-danger btn-sm remove-pharmacy-location">Remove</button></div>`);
            });
        }

        document.addEventListener('click', function(event) {
            const removeService = event.target.closest('.remove-pharmacy-service');
            if (removeService) removeService.closest('.pharmacy-service-row').remove();
            const removeBenefit = event.target.closest('.remove-pharmacy-benefit');
            if (removeBenefit) removeBenefit.closest('.pharmacy-benefit-row').remove();
            const removeLocation = event.target.closest('.remove-pharmacy-location');
            if (removeLocation) removeLocation.closest('.pharmacy-location-row').remove();
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/pharmacy/create.blade.php ENDPATH**/ ?>