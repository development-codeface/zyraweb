<div class="sidebar">
    <nav class="sidebar-nav">
        <ul class="nav">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user_manage_access')): ?>
                <li
                    class="nav-item nav-dropdown <?php echo e(request()->routeIs('admin.permissions.*') || request()->routeIs('admin.roles.*') ? 'open' : ''); ?>">
                    <a class="nav-link nav-dropdown-toggle" href="#">
                        <i class="fi fi-br-user-gear nav-icon"></i>
                        <?php echo e(trans('cruds.userManagement.title')); ?>

                    </a>
                    <ul class="nav-dropdown-items" style="margin-left:28px;">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission_access')): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.permissions.index')); ?>"
                                    class="nav-link <?php echo e(request()->routeIs('admin.permissions.*') ? 'active' : ''); ?>">
                                    <?php echo e(trans('cruds.permission.title')); ?>

                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role_access')): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.roles.index')); ?>"
                                    class="nav-link <?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>">
                                    <?php echo e(trans('cruds.role.title')); ?>

                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user_access')): ?>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.users.index')); ?>"
                        class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                        <i class="fi fi-br-users nav-icon"></i>
                        <?php echo e(trans('cruds.user.title')); ?>

                    </a>
                </li>
            <?php endif; ?>

              <li class="nav-item">
                <a href="<?php echo e(route('admin.menus.index')); ?>"
                    class="nav-link <?php echo e(request()->routeIs('admin.menus.*') ? 'active' : ''); ?>">
                    <i class="fi fi-br-paint-brush nav-icon"></i>
                    Menus
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.slider.index')); ?>"
                    class="nav-link <?php echo e(request()->routeIs('admin.slider.*') ? 'active' : ''); ?>">
                    <i class="fi fi-br-picture nav-icon"></i>
                    Slider
                </a>
            </li>
            <li class="nav-item nav-dropdown">
                <a class="nav-link nav-dropdown-toggle" href="#">
                    <i class="fi fi-br-document nav-icon"></i>
                    Blog
                </a>
                <ul class="nav-dropdown-items" style="margin-left:28px;">
                    <li class="nav-item <?php echo e(request()->routeIs('admin.blog.post.*') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('admin.blog.post.index')); ?>" class="nav-link ">
                            Post
                        </a>
                    </li>
                    <li class="nav-item <?php echo e(request()->routeIs('admin.blog.category.*') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('admin.blog.category.index')); ?>" class="nav-link ">
                            Category
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.pages.index')); ?>"
                    class="nav-link <?php echo e(request()->routeIs('admin.pages.*') ? 'active' : ''); ?>">
                    <i class="fi fi-br-layout-fluid nav-icon"></i>
                    <?php echo e(trans('cruds.cms.title')); ?>

                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.department.index')); ?>"
                    class="nav-link <?php echo e(request()->routeIs('admin.department.*') ? 'active' : ''); ?>">
                    <i class="fi fi-br-briefcase nav-icon"></i>
                    <?php echo e(trans('cruds.department.title')); ?>

                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.doctor.index')); ?>"
                    class="nav-link <?php echo e(request()->routeIs('admin.doctor.*') ? 'active' : ''); ?>">
                    <i class="fi fi-br-stethoscope nav-icon"></i>
                    <?php echo e(trans('cruds.doctor.title')); ?>

                </a>
            </li>
        </ul>
    </nav>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/partials/menu.blade.php ENDPATH**/ ?>