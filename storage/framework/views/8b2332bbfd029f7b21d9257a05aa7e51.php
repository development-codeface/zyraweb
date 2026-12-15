<header class="header-area header-1 header-absolute section-gap-x">
    <div class="container-fluid">
        <div class="row">

            <div class="col-12">
                <div class="header-wrapper ">
                    
                    <!-- site logo -->
                    <div class="site_logo">
                        <a class="logo" href="/home"><img src="assets/images/logos/kpu-logo1.png" alt="" /></a>
                    </div>
                    <!-- navigation -->
                    <div class="menu-area d-none d-lg-inline-flex align-items-center">
                        <div class="header-top-content">

                            <div class="header-info">
                                <?php if(isset($menus['header-menu'])): ?>
                                    <?php $__currentLoopData = $menus['header-menu']->menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="info-item">
                                            <a href="<?php echo e($menu->url); ?>"><?php echo e($menu->name); ?></a>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>

                            </div>
                            <p class="topbar-text">
                                Emergency <a href="tel:8089091313">808-909-1313</a>
                            </p>
                        </div>
                        <nav id="mobile-menu" class="mainmenu">
                            <ul>
                                <?php if(isset($menus['main-menu'])): ?>
                                    <?php $__currentLoopData = $menus['main-menu']->menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $menuUrl = trim((string) ($menu->url ?? ''), '/');
                                            $isSpecialityMenu = in_array($menuUrl, ['Specialities', 'specialities', 'speciality', 'spaciality'], true);
                                            $menuHref = $menu->url ?? '#';

                                            if ($isSpecialityMenu && !empty($defaultSpecialityUrl)) {
                                                $menuHref = $defaultSpecialityUrl;
                                            }
                                        ?>
                                        <?php if($menu->submenus->count() > 0): ?>
                                            <?php
                                                $megaItems = $menu->submenus->map(function ($sub) use ($isSpecialityMenu, $departmentSpecialityUrls) {
                                                    $subUrl = $sub->url ?? '#';

                                                    if ($isSpecialityMenu && !empty($departmentSpecialityUrls[$sub->name])) {
                                                        $subUrl = $departmentSpecialityUrls[$sub->name];
                                                    }

                                                    return [
                                                        'name' => $sub->name,
                                                        'url' => $subUrl,
                                                    ];
                                                });
                                                $megaColumns = $megaItems->chunk(max(1, (int) ceil($megaItems->count() / 2)));
                                                $megaDescriptions = [
                                                    'Specialities' => 'Find the right specialist care and department for every stage of treatment.',
                                                    'Medical Services' => 'Access essential hospital services, support desks, and patient care options.',
                                                    'Facilities' => 'Explore advanced facilities built for comfortable, coordinated care.',
                                                ];
                                                $megaDescription = $megaDescriptions[$menu->name] ?? 'Explore KPU Hospital services and patient support links.';
                                                $megaMenuClass = 'sub-menu kpu-mega-menu';

                                                if (in_array($menu->name, ['Specialities', 'Facilities'], true)) {
                                                    $megaMenuClass .= ' kpu-mega-menu--tight';
                                                }

                                                if ($megaItems->count() <= 2) {
                                                    $megaMenuClass .= ' kpu-mega-menu--single';
                                                }

                                                if ($menu->name === 'Specialities') {
                                                    $megaMenuClass .= ' kpu-mega-menu--specialities';
                                                }

                                                if ($menu->name === 'Facilities') {
                                                    $megaMenuClass .= ' kpu-mega-menu--facilities';
                                                }
                                            ?>
                                            <li class="has-dropdown kpu-has-mega-menu">
                                                <a href="<?php echo e($menuHref); ?>">
                                                    <?php echo e($menu->name); ?>

                                                </a>

                                                <ul class="<?php echo e($megaMenuClass); ?>">
                                                    <li class="kpu-mega-menu__col kpu-mega-menu__rail">
                                                        <span class="kpu-mega-menu__eyebrow">Explore</span>
                                                        <strong><?php echo e($menu->name); ?></strong>
                                                        <p><?php echo e($megaDescription); ?></p>

                                                        <div class="kpu-mega-menu__rail-links">
                                                            <?php $__currentLoopData = $megaItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <a href="<?php echo e($item['url']); ?>">
                                                                    <span><?php echo e($item['name']); ?></span>
                                                                    <i class="tji-arrow-right"></i>
                                                                </a>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    </li>

                                                    <li class="kpu-mega-menu__col kpu-mega-menu__link-groups">
                                                        <div class="kpu-mega-menu__section-title">Popular in <?php echo e($menu->name); ?></div>
                                                        <div class="kpu-mega-menu__columns">
                                                            <?php $__currentLoopData = $megaColumns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <div class="kpu-mega-menu__column">
                                                                    <?php $__currentLoopData = $column; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <a class="kpu-mega-menu__link" href="<?php echo e($item['url']); ?>">
                                                                            <?php echo e($item['name']); ?>

                                                                        </a>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </div>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    </li>

                                                    <li class="kpu-mega-menu__col kpu-mega-menu__quick">
                                                        <div class="kpu-mega-menu__quick-title">
                                                            <span>Quick Links</span>
                                                            <span class="kpu-mega-menu__dismiss" aria-hidden="true">&#215;</span>
                                                        </div>

                                                        <a class="kpu-mega-menu__hotline kpu-mega-menu__hotline--urgent" href="tel:8089091313">
                                                            <span>Emergency</span>
                                                            <strong>808-909-1313</strong>
                                                        </a>
                                                        <a class="kpu-mega-menu__hotline" href="tel:04843592320">
                                                            <span>Main Desk</span>
                                                            <strong>0484 359 2320</strong>
                                                        </a>
                                                        <a class="kpu-mega-menu__hotline kpu-mega-menu__hotline--soft" href="tel:8321890640">
                                                            <span>Ambulance</span>
                                                            <strong>8321 890 640</strong>
                                                        </a>

                                                        <a class="kpu-mega-menu__cta" href="#contact-form">
                                                            <span>Book Appointment</span>
                                                            <i class="tji-arrow-right-long"></i>
                                                        </a>
                                                        <a class="kpu-mega-menu__cta" href="<?php echo e(route('doctors.index', [], false)); ?>">
                                                            <span>Find Doctors</span>
                                                            <i class="tji-arrow-right-long"></i>
                                                        </a>
                                                        <a class="kpu-mega-menu__cta" href="tel:04843592320">
                                                            <span>Contact Us</span>
                                                            <i class="tji-arrow-right-long"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                        <?php else: ?>
                                            <li>
                                                <a href="<?php echo e($menuHref); ?>">
                                                    <?php echo e($menu->name); ?>

                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </ul>

                            <div class="header-button">
                                <a class="tj-primary-btn" href="#contact-form">
                                    <span class="btn-text"><span>Request Call Back</span></span>
                                </a>
                            </div>
                        </nav>
                    </div>

                    <!-- header right info -->

                    <!-- menu bar -->
                    <div class="menu_bar mobile_menu_bar d-lg-none">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Search Popup -->
</header>
<?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/header.blade.php ENDPATH**/ ?>