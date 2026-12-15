
<header class="header-area header-1 header-absolute section-gap-x">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="header-wrapper">

                    <!-- Site Logo -->
                    <div class="site_logo">
                        <a class="logo" href="/home">
                            <img
                                src="<?php echo e(asset('assets/images/logos/kpu-logo-latest.png')); ?>"
                                alt="KPU Hospital"
                            />
                        </a>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="menu-area d-none d-lg-inline-flex align-items-center">

                        <!-- Top Header -->
                        <div class="header-top-content">
                            <div class="header-info">
                                <?php if(isset($menus['header-menu'])): ?>
                                    <?php $__currentLoopData = $menus['header-menu']->menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="info-item">
                                            <a href="<?php echo e($menu->url); ?>">
                                                <?php echo e($menu->name); ?>

                                            </a>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </div>

                            <p class="topbar-text">
                                <img
                                    class="topbar-siren"
                                    src="<?php echo e(asset('assets/images/icons/sirens.png')); ?>"
                                    alt=""
                                    aria-hidden="true"
                                >
                                Emergency:
                                <a href="tel:8089091313">
                                    808-909-1313
                                </a>
                            </p>
                        </div>

                        <!-- Main Menu -->
                        <nav id="mobile-menu" class="mainmenu">
                            <ul>
                                <?php if(isset($menus['main-menu'])): ?>
                                    <?php $__currentLoopData = $menus['main-menu']->menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <?php
                                            $menuUrl = trim(
                                                (string) ($menu->url ?? ''),
                                                '/'
                                            );

                                            $isSpecialityMenu = in_array(
                                                strtolower($menuUrl),
                                                [
                                                    'specialities',
                                                    'speciality',
                                                    'spaciality'
                                                ],
                                                true
                                            );

                                            $menuHref = $menu->url ?? '#';

                                            if (
                                                $isSpecialityMenu &&
                                                !empty($defaultSpecialityUrl)
                                            ) {
                                                $menuHref = $defaultSpecialityUrl;
                                            }
                                        ?>

                                        <?php if($menu->submenus->count() > 0): ?>

                                            <?php
                                                /*
                                                 * Build submenu items.
                                                 * Keep Specialities URL mapping.
                                                 */
                                                $megaItems = $menu->submenus->map(
                                                    function ($sub) use (
                                                        $isSpecialityMenu,
                                                        $departmentSpecialityUrls
                                                    ) {
                                                        $subUrl = $sub->url ?? '#';

                                                        if (
                                                            $isSpecialityMenu &&
                                                            !empty(
                                                                $departmentSpecialityUrls[$sub->name]
                                                                ?? null
                                                            )
                                                        ) {
                                                            $subUrl =
                                                                $departmentSpecialityUrls[$sub->name];
                                                        }

                                                        return [
                                                            'name' => $sub->name,
                                                            'url' => $subUrl,
                                                        ];
                                                    }
                                                );

                                                /*
                                                 * Split links into two balanced
                                                 * columns for every mega menu.
                                                 */
                                                $half = (int) ceil(
                                                    $megaItems->count() / 2
                                                );

                                                $megaColumns = $megaItems->chunk(
                                                    max(1, $half)
                                                );

                                                /*
                                                 * Menu descriptions.
                                                 */
                                                $megaDescriptions = [
                                                    'Specialities' =>
                                                        'Find the right specialist care and department for every stage of treatment.',

                                                    'Medical Services' =>
                                                        'Access essential hospital services, support desks, and patient care options.',

                                                    'Facilities' =>
                                                        'Explore advanced facilities built for comfortable, coordinated care.',
                                                ];

                                                $megaDescription =
                                                    $megaDescriptions[$menu->name]
                                                    ?? 'Explore KPU Hospital services and patient support links.';

                                                /*
                                                 * SAME class for all mega menus.
                                                 */
                                                $megaMenuClass =
                                                    'sub-menu kpu-mega-menu';
                                            ?>

                                            <!-- Mega Menu Parent -->
                                            <li class="has-dropdown kpu-has-mega-menu">

                                                <a href="<?php echo e($menuHref); ?>">
                                                    <?php echo e($menu->name); ?>

                                                </a>

                                                <!-- Common Mega Menu -->
                                                <ul class="<?php echo e($megaMenuClass); ?>">

                                                    <!-- LEFT: Explore -->
                                                    <li class="kpu-mega-menu__col kpu-mega-menu__rail">

                                                        <span class="kpu-mega-menu__eyebrow">
                                                            Explore
                                                        </span>

                                                        <strong>
                                                            <?php echo e($menu->name); ?>

                                                        </strong>

                                                        <p>
                                                            <?php echo e($megaDescription); ?>

                                                        </p>

                                                        <div class="kpu-mega-menu__rail-links">
                                                            <?php $__currentLoopData = $megaItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <a href="<?php echo e($item['url']); ?>">
                                                                    <span>
                                                                        <?php echo e($item['name']); ?>

                                                                    </span>

                                                                    <i class="tji-arrow-right"></i>
                                                                </a>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>

                                                    </li>

                                                    <!-- CENTER: Popular Links -->
                                                    <li class="kpu-mega-menu__col kpu-mega-menu__link-groups">

                                                        <div class="kpu-mega-menu__section-title">
                                                            Popular in <?php echo e($menu->name); ?>

                                                        </div>

                                                        <div class="kpu-mega-menu__columns">

                                                            <?php $__currentLoopData = $megaColumns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <div class="kpu-mega-menu__column">

                                                                    <?php $__currentLoopData = $column; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <a
                                                                            class="kpu-mega-menu__link"
                                                                            href="<?php echo e($item['url']); ?>"
                                                                        >
                                                                            <?php echo e($item['name']); ?>

                                                                        </a>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                                </div>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                        </div>

                                                    </li>

                                                    <!-- RIGHT: Quick Links -->
                                                    <li class="kpu-mega-menu__col kpu-mega-menu__quick">

                                                        <div class="kpu-mega-menu__quick-title">
                                                            <span>Quick Links</span>

                                                            <span
                                                                class="kpu-mega-menu__dismiss"
                                                                aria-hidden="true"
                                                            >
                                                                &#215;
                                                            </span>
                                                        </div>

                                                        <!-- Emergency -->
                                                        <a
                                                            class="kpu-mega-menu__hotline kpu-mega-menu__hotline--urgent"
                                                            href="tel:8089091313"
                                                        >
                                                            <span>Emergency</span>

                                                            <strong>
                                                                808-909-1313
                                                            </strong>
                                                        </a>

                                                        <!-- Main Desk -->
                                                        <a
                                                            class="kpu-mega-menu__hotline"
                                                            href="tel:04843592320"
                                                        >
                                                            <span>Main Desk</span>

                                                            <strong>
                                                                0484 359 2320
                                                            </strong>
                                                        </a>

                                                        <!-- Ambulance -->
                                                        <a
                                                            class="kpu-mega-menu__hotline kpu-mega-menu__hotline--soft"
                                                            href="tel:8321890640"
                                                        >
                                                            <span>Ambulance</span>

                                                            <strong>
                                                                8321 890 640
                                                            </strong>
                                                        </a>

                                                        <!-- Appointment -->
                                                        <a
                                                            class="kpu-mega-menu__cta"
                                                            href="#contact-form"
                                                        >
                                                            <span>
                                                                Book Appointment
                                                            </span>

                                                            <i class="tji-arrow-right-long"></i>
                                                        </a>

                                                        <!-- Find Doctors -->
                                                        <a
                                                            class="kpu-mega-menu__cta"
                                                            href="<?php echo e(route('doctors.index', [], false)); ?>"
                                                        >
                                                            <span>
                                                                Find Doctors
                                                            </span>

                                                            <i class="tji-arrow-right-long"></i>
                                                        </a>

                                                        <!-- Contact -->
                                                        <a
                                                            class="kpu-mega-menu__cta"
                                                            href="tel:04843592320"
                                                        >
                                                            <span>
                                                                Contact Us
                                                            </span>

                                                            <i class="tji-arrow-right-long"></i>
                                                        </a>

                                                    </li>

                                                </ul>
                                            </li>

                                        <?php else: ?>

                                            <!-- Normal Menu Without Submenus -->
                                            <li>
                                                <a href="<?php echo e($menuHref); ?>">
                                                    <?php echo e($menu->name); ?>

                                                </a>
                                            </li>

                                        <?php endif; ?>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </ul>

                            <!-- Request Call Back Button -->
                            <div class="header-button">
                                <a class="tj-primary-btn" href="#contact-form">
                                    <span class="btn-text">
                                        <span>Request Call Back</span>
                                    </span>
                                </a>
                            </div>

                        </nav>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <div class="menu_bar mobile_menu_bar d-lg-none">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                </div>
            </div>
        </div>
    </div>
</header>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/header.blade.php ENDPATH**/ ?>