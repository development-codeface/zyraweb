<?php $__env->startSection('content'); ?>
    <?php
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));
        $aboutRows = old('about_tags')
            ? collect(old('about_tags'))->map(
                fn($value, $index) => [
                    'id' => old('about_tag_ids.' . $index),
                    'label' => $value,
                ],
            )
            : (!empty($aboutSection) && $aboutSection->tags->count()
                ? $aboutSection->tags->map(
                    fn($item) => [
                        'id' => $item->id,
                        'label' => $item->label,
                    ],
                )
                : collect([['id' => '', 'label' => '']]));
        $missionRows = old('mission_titles')
            ? collect(old('mission_titles'))->map(
                fn($value, $index) => [
                    'id' => old('mission_item_ids.' . $index),
                    'title' => $value,
                    'description' => old('mission_descriptions.' . $index, ''),
                ],
            )
            : (!empty($missionSection) && $missionSection->items->count()
                ? $missionSection->items->map(
                    fn($item) => [
                        'id' => $item->id,
                        'title' => $item->title,
                        'description' => $item->description,
                    ],
                )
                : collect([['id' => '', 'title' => '', 'description' => '']]));
        $featureRows = old('feature_titles')
            ? collect(old('feature_titles'))->map(
                fn($value, $index) => [
                    'id' => old('feature_item_ids.' . $index),
                    'image' => '',
                    'title' => $value,
                    'description' => old('feature_descriptions.' . $index, ''),
                ],
            )
            : (!empty($featureSection) && $featureSection->items->count()
                ? $featureSection->items->map(
                    fn($item) => [
                        'id' => $item->id,
                        'image' => $item->image,
                        'title' => $item->title,
                        'description' => $item->description,
                    ],
                )
                : collect([['id' => '', 'image' => '', 'title' => '', 'description' => '']]));
        $statRows = old('stat_values')
            ? collect(old('stat_values'))->map(
                fn($value, $index) => [
                    'id' => old('stat_item_ids.' . $index),
                    'title' => old('stat_titles.' . $index, ''),
                    'value' => $value,
                    'benchmark' => old('stat_benchmarks.' . $index, ''),
                ],
            )
            : (!empty($statSection) && $statSection->items->count()
                ? $statSection->items->map(
                    fn($item) => [
                        'id' => $item->id,
                        'title' => $item->title,
                        'value' => $item->value,
                        'benchmark' => $item->benchmark,
                    ],
                )
                : collect([['id' => '', 'title' => '', 'value' => '', 'benchmark' => '']]));
        $faqRows = old('faq_questions')
            ? collect(old('faq_questions'))->map(
                fn($value, $index) => [
                    'id' => old('faq_item_ids.' . $index),
                    'question' => $value,
                    'answer' => old('faq_answers.' . $index, ''),
                ],
            )
            : (!empty($faqSection) && $faqSection->items->count()
                ? $faqSection->items->map(
                    fn($item) => ['id' => $item->id, 'question' => $item->question, 'answer' => $item->answer],
                )
                : collect([['id' => '', 'question' => '', 'answer' => '']]));
    ?>
    <style>
        .about-editor-card {
            border: 0;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 24px 70px rgba(7, 53, 60, .12);
            background: linear-gradient(180deg, #eef8f7 0%, #fff 22%)
        }

        .about-editor-header {
            padding: 1.35rem 1.75rem;
            border: 0;
            background: radial-gradient(circle at top right, rgba(255, 255, 255, .26), transparent 24%), linear-gradient(135deg, #0b4f5b 0%, #0e6d64 52%, #18a07f 100%)
        }

        .about-editor-header p {
            margin: 0;
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700
        }

        .about-editor-body {
            padding: 1.75rem
        }

        .about-page-intro {
            display: flex;
            justify-content: space-between;
            gap: 1.5rem;
            padding: 1.5rem 1.6rem;
            margin-bottom: 1.75rem;
            border: 1px solid rgba(14, 109, 100, .12);
            border-radius: 24px;
            background: linear-gradient(135deg, #f8fffe 0%, #eef7f6 100%)
        }

        .about-page-badge {
            display: inline-flex;
            padding: .45rem .85rem;
            border-radius: 999px;
            background: rgba(11, 79, 91, .1);
            color: #0b4f5b;
            font-size: .82rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase
        }

        .about-page-intro h2 {
            margin: .85rem 0 .5rem;
            color: #12343a;
            font-size: 2rem;
            font-weight: 800
        }

        .about-page-intro p {
            margin: 0;
            color: #577277;
            line-height: 1.7
        }

        .about-page-meta {
            min-width: 240px;
            padding: 1rem 1.1rem;
            border-radius: 20px;
            background: #fff;
            border: 1px solid rgba(14, 109, 100, .12)
        }

        .about-page-meta span {
            display: block;
            margin-bottom: .35rem;
            color: #18a07f;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase
        }

        .about-page-meta strong {
            display: block;
            color: #12343a;
            font-size: 1.05rem;
            font-weight: 800;
            line-height: 1.45
        }

        #aboutMenu {
            position: sticky;
            top: 20px;
            display: flex;
            flex-direction: column;
            gap: .85rem;
            padding: 1rem;
            border: 1px solid rgba(14, 109, 100, .12);
            border-radius: 24px;
            background: linear-gradient(180deg, #f7fcfb 0%, #eef7f6 100%)
        }

        #aboutMenu .list-group-item {
            display: flex;
            align-items: center;
            gap: .9rem;
            min-height: 76px;
            padding: 1rem .95rem;
            border: 1px solid transparent;
            border-radius: 18px;
            background: #fff;
            color: #24474d;
            box-shadow: 0 14px 32px rgba(9, 42, 49, .06)
        }

        #aboutMenu .quality-tab-trigger {
            width: 100%;
            border: 1px solid transparent;
            text-align: left;
            cursor: pointer;
            appearance: none
        }

        #aboutMenu .quality-tab-trigger:focus {
            outline: none
        }

        .quality-builder-grid {
            align-items: flex-start
        }

        .quality-sidebar-column,
        .quality-content-column {
            align-self: flex-start
        }

        #aboutMenu .list-group-item.active {
            background: linear-gradient(135deg, #0b4f5b 0%, #0f7b6b 58%, #18a07f 100%);
            color: #fff;
            box-shadow: 0 22px 40px rgba(11, 79, 91, .28)
        }

        .about-nav-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 14px;
            background: rgba(11, 79, 91, .08);
            color: #0b4f5b;
            font-size: .9rem;
            font-weight: 800
        }

        #aboutMenu .active .about-nav-count {
            background: rgba(255, 255, 255, .16);
            color: #fff
        }

        .about-nav-copy {
            display: flex;
            flex-direction: column;
            gap: .18rem
        }

        .about-nav-copy strong {
            font-size: .98rem;
            font-weight: 700
        }

        .about-nav-copy small {
            font-size: .78rem;
            color: #6d878b
        }

        #aboutMenu .active .about-nav-copy small {
            color: rgba(255, 255, 255, .82)
        }

        .editor-section-head {
            margin-bottom: 1.35rem
        }

        .editor-section-kicker {
            display: inline-flex;
            padding: .45rem .8rem;
            border-radius: 999px;
            background: rgba(24, 160, 127, .1);
            color: #0f7b6b;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase
        }

        .editor-section-title {
            margin: 1rem 0 .45rem;
            color: #16393f;
            font-size: 1.8rem;
            font-weight: 800
        }

        .editor-section-copy {
            margin: 0;
            color: #607b80;
            line-height: 1.7
        }

        .about-form-shell {
            padding: 1.6rem;
            border: 1px solid rgba(15, 77, 87, .1);
            border-radius: 24px;
            background: linear-gradient(180deg, #fff 0%, #fbfefe 100%);
            box-shadow: 0 18px 44px rgba(10, 49, 56, .08)
        }

        .about-editor-card .form-group {
            margin-bottom: 1.15rem
        }

        .about-editor-card label {
            display: inline-block;
            margin-bottom: .5rem;
            color: #173b40;
            font-size: .92rem;
            font-weight: 700
        }

        .about-editor-card .form-control {
            min-height: 52px;
            border: 1px solid #d5e4e3;
            border-radius: 16px;
            background: #fdfefe;
            color: #173b40;
            padding: .9rem 1rem
        }

        .about-editor-card textarea.form-control {
            min-height: 140px;
            resize: vertical
        }

        .about-editor-card .ck-editor__editable_inline {
            min-height: 220px;
            padding: 1rem 1.1rem;
            color: #173b40
        }

        .about-editor-card .ck.ck-editor__main > .ck-editor__editable,
        .about-editor-card .ck.ck-toolbar {
            border-color: #d5e4e3
        }

        .about-editor-card .help-block {
            display: inline-block;
            margin-top: .45rem;
            color: #80979b;
            font-size: .8rem
        }

        .about-editor-card .btn {
            border: 0;
            border-radius: 14px;
            font-weight: 700;
            padding: .82rem 1.2rem
        }

        .about-editor-card .btn-success {
            min-width: 190px;
            background: linear-gradient(135deg, #0c6d63 0%, #18a07f 100%)
        }

        .about-editor-card .btn-outline-primary {
            background: linear-gradient(135deg, #143f58 0%, #1c6a87 100%);
            color: #fff
        }

        .about-editor-card .btn-outline-danger {
            background: linear-gradient(135deg, #c25555 0%, #dc6f6f 100%);
            color: #fff
        }

        .repeatable-item {
            margin-bottom: 1rem;
            padding: 1.2rem;
            border: 1px solid rgba(14, 109, 100, .12);
            border-radius: 20px;
            background: linear-gradient(180deg, #fcfffe 0%, #f4fbfa 100%)
        }

        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem
        }

        .image-box {
            width: 100%;
            max-width: 260px;
            height: 220px;
            border: 1px dashed #9bc7bf;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f7fbfa 0%, #edf6f5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px
        }

        .triangle-placeholder {
            width: 0;
            height: 0;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-bottom: 40px solid #91afa9
        }

        .image-box img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 18px
        }

        .quality-alert {
            margin-bottom: 1.5rem;
            border-radius: 18px;
            border: 0
        }

        @media (max-width:991.98px) {
            .about-editor-body {
                padding: 1.25rem
            }

            .about-page-intro {
                flex-direction: column
            }

            .about-page-meta {
                width: 100%;
                min-width: 0
            }

            #aboutMenu {
                position: static;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .about-nav-copy small {
                display: none
            }

            .about-form-shell {
                padding: 1.25rem
            }
        }

        @media (max-width:767.98px) {
            #aboutMenu {
                grid-template-columns: 1fr
            }

            .about-page-intro h2,
            .editor-section-title {
                font-size: 1.45rem
            }

            .about-editor-card .btn-success,
            .about-editor-card .btn-outline-primary {
                width: 100%
            }
        }
    </style>
    <div class="card about-editor-card">
        <div class="card-header about-editor-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i> Quality Page</p>
        </div>
        <div class="card-body about-editor-body">
            <?php if(session('success')): ?>
                <div id="qualitySuccessAlert" class="alert alert-success quality-alert"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div class="row quality-builder-grid">
                <div class="col-md-3 mb-4 quality-sidebar-column">
                    <div class="list-group" id="aboutMenu" role="tablist">
                        <button type="button" class="list-group-item list-group-item-action quality-tab-trigger <?php echo e($activeTab === 'bannerSection' ? 'active' : ''); ?>" data-tab-target="bannerSection">
                            <span class="about-nav-count">01</span>
                            <span class="about-nav-copy"><strong>Hero Banner</strong><small>Top title and visual</small></span>
                        </button>
                        <button type="button" class="list-group-item list-group-item-action quality-tab-trigger <?php echo e($activeTab === 'aboutSection' ? 'active' : ''); ?>" data-tab-target="aboutSection">
                            <span class="about-nav-count">02</span>
                            <span class="about-nav-copy"><strong>Commitment Section</strong><small>Dynamic tj-about-section content</small></span>
                        </button>
                        <button type="button" class="list-group-item list-group-item-action quality-tab-trigger <?php echo e($activeTab === 'missionSection' ? 'active' : ''); ?>" data-tab-target="missionSection">
                            <span class="about-nav-count">03</span>
                            <span class="about-nav-copy"><strong>Quality Programs</strong><small>Assurance program cards</small></span>
                        </button>
                        <button type="button" class="list-group-item list-group-item-action quality-tab-trigger <?php echo e($activeTab === 'featureSection' ? 'active' : ''); ?>" data-tab-target="featureSection">
                            <span class="about-nav-count">04</span>
                            <span class="about-nav-copy"><strong>Accreditations</strong><small>Standards and certification cards</small></span>
                        </button>
                        <button type="button" class="list-group-item list-group-item-action quality-tab-trigger <?php echo e($activeTab === 'statsSection' ? 'active' : ''); ?>" data-tab-target="statsSection">
                            <span class="about-nav-count">05</span>
                            <span class="about-nav-copy"><strong>Quality Metrics</strong><small>Counter values and labels</small></span>
                        </button>
                        <button type="button" class="list-group-item list-group-item-action quality-tab-trigger <?php echo e($activeTab === 'faqSection' ? 'active' : ''); ?>" data-tab-target="faqSection">
                            <span class="about-nav-count">06</span>
                            <span class="about-nav-copy"><strong>Patient Safety</strong><small>Safety accordion and image</small></span>
                        </button>
                    </div>
                </div>
                <div class="col-md-9 quality-content-column">
                    <div class="tab-content">
                        <div class="tab-pane fade <?php echo e($activeTab === 'bannerSection' ? 'show active' : ''); ?>"
                            id="bannerSection">
                            <div class="editor-section-head"><span class="editor-section-kicker">Section 01</span>
                                <h1 class="editor-section-title">Hero Banner</h1>
                                <p class="editor-section-copy">Update the badge, heading, and hero image shown at the top of
                                    the public quality page.</p>
                            </div>
                            <form class="about-form-shell" method="POST" action="<?php echo e(route('admin.quality.banner.store')); ?>"
                                enctype="multipart/form-data"><?php echo csrf_field(); ?><input type="hidden" name="active_tab"
                                    value="bannerSection"><input type="hidden" name="pages_id"
                                    value="<?php echo e($id); ?>"><input type="hidden" name="banner_id"
                                    value="<?php echo e($banner->id ?? ''); ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group"><label class="required">Badge Text</label><input
                                                type="text" name="banner_badge_text"
                                                class="form-control <?php echo e($errors->has('banner_badge_text') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('banner_badge_text', $banner->badge_text ?? '')); ?>"
                                                placeholder="Quality Care">
                                            <?php if($errors->has('banner_badge_text')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('banner_badge_text')); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group"><label class="required">Title</label><input type="text"
                                                name="banner_title"
                                                class="form-control <?php echo e($errors->has('banner_title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('banner_title', $banner->title ?? '')); ?>"
                                                placeholder="Committed to quality in every patient journey">
                                            <?php if($errors->has('banner_title')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('banner_title')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group"><label class="required">Banner Image</label>
                                    <div class="image-box" onclick="document.getElementById('banner_image').click();">
                                        <?php if(!empty($banner?->image)): ?>
                                            <img src="<?php echo e(asset($banner->image)); ?>" id="bannerPreview"
                                            style="display:block;"><?php else: ?><div class="triangle-placeholder"
                                                id="bannerPlaceholder"></div><img id="bannerPreview" style="display:none;">
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" name="banner_image" id="banner_image" accept="image/*"
                                        class="d-none <?php echo e($errors->has('banner_image') ? 'is-invalid' : ''); ?>"
                                        onchange="previewBanner(this)">
                                    <?php if($errors->has('banner_image')): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors->first('banner_image')); ?></div>
                                    <?php endif; ?>
                                    <span class="help-block">
                                        Use the same image-box upload style as the About page.</span>
                                </div>
                                <div class="form-group mb-0"><button class="btn btn-success"
                                        type="submit"><?php echo e(trans('global.save')); ?></button></div>
                            </form>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab === 'aboutSection' ? 'show active' : ''); ?>"
                            id="aboutSection">
                            <div class="editor-section-head"><span class="editor-section-kicker">Section 02</span>
                                <h1 class="editor-section-title">Commitment Section</h1>
                                <p class="editor-section-copy">Manage the dynamic content shown inside the quality page `tj-about-section`, including title, description, image, and tags.</p>
                            </div>
                            <form class="about-form-shell" method="POST"
                                action="<?php echo e(route('admin.quality.about.store')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?><input type="hidden"
                                    name="active_tab" value="aboutSection"><input type="hidden" name="pages_id"
                                    value="<?php echo e($id); ?>"><input type="hidden" name="about_section_id"
                                    value="<?php echo e($aboutSection->id ?? ''); ?>">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group"><label class="required">Badge Text</label><input
                                                type="text" name="about_badge_text"
                                                class="form-control <?php echo e($errors->has('about_badge_text') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('about_badge_text', $aboutSection->badge_text ?? '')); ?>"
                                                placeholder="Our Commitment">
                                            <?php if($errors->has('about_badge_text')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('about_badge_text')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group"><label class="required">Heading</label><input
                                                type="text" name="about_title"
                                                class="form-control <?php echo e($errors->has('about_title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('about_title', $aboutSection->title ?? '')); ?>"
                                                placeholder="Innovating Today">
                                            <?php if($errors->has('about_title')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('about_title')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group"><label class="required">Description</label>
                                    <textarea name="about_description" id="about_description" rows="4"
                                        class="form-control <?php echo e($errors->has('about_description') ? 'is-invalid' : ''); ?>"
                                        placeholder="Write the description for the quality commitment section"><?php echo e(old('about_description', $aboutSection->description ?? '')); ?></textarea>
                                    <?php if($errors->has('about_description')): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors->first('about_description')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group"><label>Section Image</label>
                                    <div class="image-box" onclick="document.getElementById('about_image').click();">
                                        <?php if(!empty($aboutSection?->image)): ?>
                                            <img src="<?php echo e(asset($aboutSection->image)); ?>" id="aboutPreview"
                                                style="display:block;"><?php else: ?><div class="triangle-placeholder"
                                                id="aboutPlaceholder"></div><img id="aboutPreview" style="display:none;">
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" name="about_image" id="about_image" accept="image/*"
                                        class="d-none <?php echo e($errors->has('about_image') ? 'is-invalid' : ''); ?>"
                                        onchange="previewAbout(this)">
                                    <?php if($errors->has('about_image')): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors->first('about_image')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div id="aboutRows">
                                    <?php $__currentLoopData = $aboutRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo $__env->make('admin.quality.about-tag-row', ['row' => $row, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div><button type="button" id="addAboutRow" class="btn btn-outline-primary mb-3">+
                                    Add Tag Item</button>
                                <div class="form-group mb-0"><button class="btn btn-success"
                                        type="submit"><?php echo e(trans('global.save')); ?></button></div>
                            </form>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab === 'missionSection' ? 'show active' : ''); ?>"
                            id="missionSection">
                            <div class="editor-section-head"><span class="editor-section-kicker">Section 03</span>
                                <h1 class="editor-section-title">Quality Assurance Programs</h1>
                                <p class="editor-section-copy">Manage the heading, introduction, and program cards shown in the first quality section.</p>
                            </div>
                            <form class="about-form-shell" method="POST"
                                action="<?php echo e(route('admin.quality.mission.store')); ?>"><?php echo csrf_field(); ?><input type="hidden"
                                    name="active_tab" value="missionSection"><input type="hidden" name="pages_id"
                                    value="<?php echo e($id); ?>"><input type="hidden" name="mission_section_id"
                                    value="<?php echo e($missionSection->id ?? ''); ?>">
                                <div class="form-group"><label class="required">Heading</label><input type="text"
                                        name="mission_title"
                                        class="form-control <?php echo e($errors->has('mission_title') ? 'is-invalid' : ''); ?>"
                                        value="<?php echo e(old('mission_title', $missionSection->title ?? '')); ?>"
                                        placeholder="Robust Quality Assurance Programs">
                                    <?php if($errors->has('mission_title')): ?><div class="invalid-feedback"><?php echo e($errors->first('mission_title')); ?></div><?php endif; ?>
                                </div>
                                <div class="form-group"><label class="required">Description</label>
                                    <textarea name="mission_description" rows="4" class="form-control <?php echo e($errors->has('mission_description') ? 'is-invalid' : ''); ?>" placeholder="Describe the quality assurance programs."><?php echo e(old('mission_description', $missionSection->description ?? '')); ?></textarea>
                                    <?php if($errors->has('mission_description')): ?><div class="invalid-feedback"><?php echo e($errors->first('mission_description')); ?></div><?php endif; ?>
                                </div>

                                <div id="missionRows">
                                    <?php $__currentLoopData = $missionRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo $__env->make('admin.quality.mission-row', ['row' => $row, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div><button type="button" id="addMissionRow" class="btn btn-outline-primary mb-3">+
                                    Add Program Card</button>
                                <div class="form-group mb-0"><button class="btn btn-success"
                                        type="submit"><?php echo e(trans('global.save')); ?></button></div>
                            </form>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab === 'featureSection' ? 'show active' : ''); ?>"
                            id="featureSection">
                            <div class="editor-section-head"><span class="editor-section-kicker">Section 04</span>
                                <h1 class="editor-section-title">Accreditations &amp; Certifications</h1>
                                <p class="editor-section-copy">Manage the standards introduction and the accreditation cards displayed beside it.</p>
                            </div>
                            <form class="about-form-shell" method="POST"
                                action="<?php echo e(route('admin.quality.features.store')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?><input type="hidden"
                                    name="active_tab" value="featureSection"><input type="hidden" name="pages_id"
                                    value="<?php echo e($id); ?>"><input type="hidden" name="feature_section_id"
                                    value="<?php echo e($featureSection->id ?? ''); ?>">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group"><label class="required">Eyebrow Text</label><input
                                                type="text" name="feature_badge_text"
                                                class="form-control <?php echo e($errors->has('feature_badge_text') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('feature_badge_text', $featureSection->badge_text ?? '')); ?>"
                                                placeholder="Our Standards">
                                            <?php if($errors->has('feature_badge_text')): ?><div class="invalid-feedback"><?php echo e($errors->first('feature_badge_text')); ?></div><?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group"><label class="required">Heading</label><input
                                                type="text" name="feature_title"
                                                class="form-control <?php echo e($errors->has('feature_title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('feature_title', $featureSection->title ?? '')); ?>"
                                                placeholder="Accreditations &amp; Certifications">
                                            <?php if($errors->has('feature_title')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('feature_title')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group"><label class="required">Description</label>
                                    <textarea name="feature_description" rows="4"
                                        class="form-control <?php echo e($errors->has('feature_description') ? 'is-invalid' : ''); ?>"
                                        placeholder="Describe the quality cards section"><?php echo e(old('feature_description', $featureSection->description ?? '')); ?></textarea>
                                    <?php if($errors->has('feature_description')): ?>
                                        <div class="invalid-feedback"><?php echo e($errors->first('feature_description')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div id="featureRows">
                                    <?php $__currentLoopData = $featureRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo $__env->make('admin.quality.feature-row', [
                                            'row' => $row,
                                            'index' => $index,
                                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div><button type="button" id="addFeatureRow" class="btn btn-outline-primary mb-3">+
                                    Add Accreditation Card</button>
                                <div class="form-group mb-0"><button class="btn btn-success"
                                        type="submit"><?php echo e(trans('global.save')); ?></button></div>
                            </form>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab === 'statsSection' ? 'show active' : ''); ?>"
                            id="statsSection">
                            <div class="editor-section-head"><span class="editor-section-kicker">Section 05</span>
                                <h1 class="editor-section-title">Quality Metrics</h1>
                                <p class="editor-section-copy">Manage the metric cards used in the dark stats block of the
                                    quality page.</p>
                            </div>
                            <form class="about-form-shell" method="POST"
                                action="<?php echo e(route('admin.quality.stats.store')); ?>"><?php echo csrf_field(); ?><input type="hidden"
                                    name="active_tab" value="statsSection"><input type="hidden" name="pages_id"
                                    value="<?php echo e($id); ?>"><input type="hidden" name="stat_section_id"
                                    value="<?php echo e($statSection->id ?? ''); ?>">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group"><label class="required">Badge Text</label><input
                                                type="text" name="stats_badge_text"
                                                class="form-control <?php echo e($errors->has('stats_badge_text') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('stats_badge_text', $statSection->badge_text ?? '')); ?>"
                                                placeholder="Performance">
                                            <?php if($errors->has('stats_badge_text')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('stats_badge_text')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group"><label class="required">Heading</label><input
                                                type="text" name="stats_title"
                                                class="form-control <?php echo e($errors->has('stats_title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('stats_title', $statSection->title ?? '')); ?>"
                                                placeholder="Quality Metrics">
                                            <?php if($errors->has('stats_title')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('stats_title')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group"><label class="required">Description</label>
                                    <textarea name="stats_description" rows="4"
                                        class="form-control <?php echo e($errors->has('stats_description') ? 'is-invalid' : ''); ?>"
                                        placeholder="Describe the stats section"><?php echo e(old('stats_description', $statSection->description ?? '')); ?></textarea>
                                    <?php if($errors->has('stats_description')): ?>
                                        <div class="invalid-feedback"><?php echo e($errors->first('stats_description')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div id="statRows">
                                    <?php $__currentLoopData = $statRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo $__env->make('admin.quality.stat-row', [
                                            'row' => $row,
                                            'index' => $index,
                                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div><button type="button" id="addStatRow" class="btn btn-outline-primary mb-3">+ Add
                                    Stat Card</button>
                                <div class="form-group mb-0"><button class="btn btn-success"
                                        type="submit"><?php echo e(trans('global.save')); ?></button></div>
                            </form>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab === 'faqSection' ? 'show active' : ''); ?>"
                            id="faqSection">
                            <div class="editor-section-head"><span class="editor-section-kicker">Section 06</span>
                                <h1 class="editor-section-title">Patient Safety</h1>
                                <p class="editor-section-copy">Manage the patient safety introduction, image overlay, and safety accordion shown below the metrics.</p>
                            </div>
                            <form class="about-form-shell" method="POST"
                                action="<?php echo e(route('admin.quality.faq.store')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?><input
                                    type="hidden" name="active_tab" value="faqSection"><input type="hidden" name="pages_id"
                                    value="<?php echo e($id); ?>"><input type="hidden" name="faq_section_id"
                                    value="<?php echo e($faqSection->id ?? ''); ?>">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group"><label class="required">Badge Text</label><input
                                                type="text" name="faq_badge_text"
                                                class="form-control <?php echo e($errors->has('faq_badge_text') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('faq_badge_text', $faqSection->badge_text ?? '')); ?>"
                                                placeholder="Patient First">
                                            <?php if($errors->has('faq_badge_text')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('faq_badge_text')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group"><label class="required">Heading</label><input
                                                type="text" name="faq_title"
                                                class="form-control <?php echo e($errors->has('faq_title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('faq_title', $faqSection->title ?? '')); ?>"
                                                placeholder="Dedicated Patient Safety Initiatives">
                                            <?php if($errors->has('faq_title')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('faq_title')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group"><label class="required">Description</label>
                                    <textarea name="faq_description" rows="4"
                                        class="form-control <?php echo e($errors->has('faq_description') ? 'is-invalid' : ''); ?>"
                                        placeholder="Describe the patient safety initiatives."><?php echo e(old('faq_description', $faqSection->description ?? '')); ?></textarea>
                                    <?php if($errors->has('faq_description')): ?>
                                        <div class="invalid-feedback"><?php echo e($errors->first('faq_description')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group"><label class="required">Image Badge Text</label><input type="text" name="faq_image_badge_text" class="form-control <?php echo e($errors->has('faq_image_badge_text') ? 'is-invalid' : ''); ?>" value="<?php echo e(old('faq_image_badge_text', $faqSection->image_badge_text ?? '')); ?>" placeholder="Emergency Care"><?php if($errors->has('faq_image_badge_text')): ?><div class="invalid-feedback"><?php echo e($errors->first('faq_image_badge_text')); ?></div><?php endif; ?></div></div>
                                    <div class="col-md-6"><div class="form-group"><label class="required">Image Heading</label><input type="text" name="faq_image_title" class="form-control <?php echo e($errors->has('faq_image_title') ? 'is-invalid' : ''); ?>" value="<?php echo e(old('faq_image_title', $faqSection->image_title ?? '')); ?>" placeholder="Your Safety Is Our Priority"><?php if($errors->has('faq_image_title')): ?><div class="invalid-feedback"><?php echo e($errors->first('faq_image_title')); ?></div><?php endif; ?></div></div>
                                </div>
                                <div class="form-group"><label class="required">Section Image</label>
                                    <div class="image-box" onclick="document.getElementById('faq_image').click();">
                                        <?php if(!empty($faqSection?->image)): ?>
                                            <img src="<?php echo e(asset($faqSection->image)); ?>" id="faqPreview"
                                                style="display:block;"><?php else: ?><div class="triangle-placeholder"
                                                id="faqPlaceholder"></div><img id="faqPreview" style="display:none;">
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" name="faq_image" id="faq_image" accept="image/*"
                                        class="d-none <?php echo e($errors->has('faq_image') ? 'is-invalid' : ''); ?>"
                                        onchange="previewFaq(this)">
                                    <?php if($errors->has('faq_image')): ?>
                                        <div class="invalid-feedback d-block"><?php echo e($errors->first('faq_image')); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div id="faqRows">
                                    <?php $__currentLoopData = $faqRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo $__env->make('admin.quality.faq-row', ['row' => $row, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div><button type="button" id="addFaqRow" class="btn btn-outline-primary mb-3">+ Add
                                    FAQ Item</button>
                                <div class="form-group mb-0"><button class="btn btn-success"
                                        type="submit"><?php echo e(trans('global.save')); ?></button></div>
                            </form>
                        </div>
                        <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>
    <script>
        function previewBanner(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('bannerPreview');
                const placeholder = document.getElementById('bannerPlaceholder');

                if (!img) {
                    return;
                }

                img.src = e.target.result;
                img.style.display = 'block';

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }

        function previewAbout(input) {
            if (!input.files || !input.files[0]) {
                return;
            }
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('aboutPreview');
                const placeholder = document.getElementById('aboutPlaceholder');
                if (!img) {
                    return;
                }
                img.src = e.target.result;
                img.style.display = 'block';
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
        function previewFaq(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('faqPreview');
                const placeholder = document.getElementById('faqPlaceholder');

                if (!img) {
                    return;
                }

                img.src = e.target.result;
                img.style.display = 'block';

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }

        function previewFeatureImage(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const row = input.closest('.feature-row');
            const image = row ? row.querySelector('.feature-image-preview') : null;
            const placeholder = row ? row.querySelector('.feature-image-placeholder') : null;

            if (!image) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                image.src = e.target.result;
                image.style.display = 'block';

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }

        function initializeQualityEditors() {
            const aboutDescriptionField = document.getElementById('about_description');

            if (!aboutDescriptionField || typeof ClassicEditor === 'undefined') {
                return;
            }

            if (aboutDescriptionField.dataset.editorInitialized === 'true') {
                return;
            }

            aboutDescriptionField.dataset.editorInitialized = 'true';

            ClassicEditor.create(aboutDescriptionField, {
                toolbar: [
                    'bold',
                    'italic',
                    'bulletedList',
                    'numberedList',
                    'blockQuote',
                    'undo',
                    'redo',
                ],
            }).catch(function(error) {
                delete aboutDescriptionField.dataset.editorInitialized;
                console.error(error);
            });
        }

        function initializeQualityTabs() {
            const triggers = Array.from(document.querySelectorAll('#aboutMenu .quality-tab-trigger'));
            const panes = Array.from(document.querySelectorAll('.tab-content .tab-pane'));

            if (!triggers.length || !panes.length) {
                return;
            }

            triggers.forEach(function(trigger) {
                trigger.onclick = function() {
                    const targetId = this.getAttribute('data-tab-target');

                    triggers.forEach(function(item) {
                        item.classList.remove('active');
                    });

                    panes.forEach(function(pane) {
                        pane.classList.remove('show', 'active');
                    });

                    this.classList.add('active');

                    const targetPane = document.getElementById(targetId);
                    if (targetPane) {
                        targetPane.classList.add('show', 'active');
                    }
                };
            });
        }

        function bindRemoveRows(scope) {
            scope.querySelectorAll('.js-remove-row').forEach(function(button) {
                button.onclick = function() {
                    const row = this.closest('.repeatable-item');
                    if (row) {
                        row.remove();
                    }
                };
            });
        }

        function addRow(target, html) {
            const targetElement = document.getElementById(target);
            if (!targetElement) {
                return;
            }

            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const element = wrapper.firstElementChild;

            if (!element) {
                return;
            }

            targetElement.appendChild(element);
            bindRemoveRows(element);
        }

        function initializeQualityBuilder() {
            initializeQualityTabs();
            bindRemoveRows(document);

            const successAlert = document.getElementById('qualitySuccessAlert');
            if (successAlert) {
                setTimeout(function() {
                    successAlert.style.transition = 'opacity .25s ease';
                    successAlert.style.opacity = '0';
                    setTimeout(function() {
                        successAlert.remove();
                    }, 250);
                }, 2000);
            }

            const aboutButton = document.getElementById('addAboutRow');
            if (aboutButton) {
                aboutButton.onclick = function() {
                    addRow('aboutRows', `<div class="repeatable-item about-tag-row"><div class="item-top"><strong>Tag Item</strong><button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button></div><input type="hidden" name="about_tag_ids[]" value=""><div class="form-group mb-0"><label class="required">Tag Label</label><input type="text" name="about_tags[]" class="form-control" placeholder="Patient Safety"></div></div>`);
                };
            }
            const missionButton = document.getElementById('addMissionRow');
            if (missionButton) {
                missionButton.onclick = function() {
                    addRow('missionRows', `<div class="repeatable-item mission-row"><div class="item-top"><strong>Program Card</strong><button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button></div><input type="hidden" name="mission_item_ids[]" value=""><div class="form-group"><label class="required">Title</label><input type="text" name="mission_titles[]" class="form-control" placeholder="Continuous Quality Improvement"></div><div class="form-group mb-0"><label class="required">Description</label><textarea name="mission_descriptions[]" rows="4" class="form-control" placeholder="Describe the program"></textarea></div></div>`);
                };
            }

            const featureButton = document.getElementById('addFeatureRow');
            if (featureButton) {
                featureButton.onclick = function() {
                    addRow('featureRows', `<div class="repeatable-item feature-row"><div class="item-top"><strong>Accreditation Card</strong><button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button></div><input type="hidden" name="feature_item_ids[]" value=""><div class="row"><div class="col-md-4"><div class="form-group"><label class="required">Accreditation Image</label><div class="image-box" onclick="this.closest('.feature-row').querySelector('.feature-image-input').click();"><div class="triangle-placeholder feature-image-placeholder"></div><img class="feature-image-preview" src="" alt="" style="display:none;"></div><input type="file" name="feature_images[]" accept="image/jpeg,image/png,image/webp" class="d-none feature-image-input" onchange="previewFeatureImage(this)"></div></div><div class="col-md-8"><div class="form-group"><label class="required">Title</label><input type="text" name="feature_titles[]" class="form-control" placeholder="Joint Commission International (JCI)"></div></div></div><div class="form-group mb-0"><label class="required">Description</label><textarea name="feature_descriptions[]" rows="4" class="form-control" placeholder="Describe the accreditation"></textarea></div></div>`);
                };
            }

            const statButton = document.getElementById('addStatRow');
            if (statButton) {
                statButton.onclick = function() {
                    addRow('statRows', `<div class="repeatable-item stat-row"><div class="item-top"><strong>Metric Card</strong><button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button></div><input type="hidden" name="stat_item_ids[]" value=""><div class="row"><div class="col-md-4"><div class="form-group"><label class="required">Metric Title</label><input type="text" name="stat_titles[]" class="form-control" placeholder="Hospital Infection Rate"></div></div><div class="col-md-4"><div class="form-group"><label class="required">Value</label><input type="text" name="stat_values[]" class="form-control" placeholder="1.2%"></div></div><div class="col-md-4"><div class="form-group mb-0"><label class="required">Benchmark Text</label><input type="text" name="stat_benchmarks[]" class="form-control" placeholder="Industry avg: 2.5%"></div></div></div></div>`);
                };
            }

            const faqButton = document.getElementById('addFaqRow');
            if (faqButton) {
                faqButton.onclick = function() {
                    addRow('faqRows', `<div class="repeatable-item faq-row"><div class="item-top"><strong>Safety Accordion Item</strong><button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button></div><input type="hidden" name="faq_item_ids[]" value=""><div class="form-group"><label class="required">Question</label><input type="text" name="faq_questions[]" class="form-control" placeholder="Medication Safety Protocols"></div><div class="form-group mb-0"><label class="required">Answer</label><textarea name="faq_answers[]" rows="4" class="form-control" placeholder="Write the safety information shown when this item opens."></textarea></div></div>`);
                };
            }
        }

        if (!window.qualityBuilderInitialized) {
            window.qualityBuilderInitialized = true;

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeQualityBuilder, { once: true });
            } else {
                initializeQualityBuilder();
            }
        }
    </script>
<?php $__env->stopSection(); ?>












<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/quality/create.blade.php ENDPATH**/ ?>