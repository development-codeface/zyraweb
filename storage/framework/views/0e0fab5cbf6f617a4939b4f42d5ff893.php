<?php $__env->startSection('content'); ?>
   <style>
        td .action-buttons {
            display: flex;
            gap: 5px;
        }
    </style>
    <div class="card">
        <div class="card-header">

            <p> <i class="fi fi-br-list mr_15_icc"></i> <?php echo e(trans('cruds.user.title')); ?> <?php echo e(trans('global.list')); ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user_create')): ?>
                </p>
                <div style="margin-bottom: 10px;" class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success " href="<?php echo e(route('admin.users.create')); ?>">
                            <i class="fi fi-br-plus-small mr_5"></i>
                            <?php echo e(trans('global.add')); ?> <?php echo e(trans('cruds.user.title_singular')); ?>

                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-User">
                    <thead>
                        <tr>

                            <th>
                                <i class="fi fi-br-hastag ictabl "></i>
                                <?php echo e(trans('cruds.user.fields.id')); ?>

                            </th>
                            <th><i class="fi fi-br-users-alt ictabl"></i>
                                <?php echo e(trans('cruds.user.fields.name')); ?>

                            </th>
                            <th>
                                <i class="fi fi-br-envelope ictabl"></i>
                                <?php echo e(trans('cruds.user.fields.email')); ?>

                            </th>
                            <!--<th>
                                    <?php echo e(trans('cruds.user.fields.email_verified_at')); ?>

                                </th> -->
                            <th><i class="fi fi-sr-apps-sort ictabl"></i>
                                <?php echo e(trans('cruds.user.fields.roles')); ?>

                            </th>
                            <th>
                                <i class="fi fi-br-apps-add ictabl"></i>
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr data-entry-id="<?php echo e($user->id); ?>">

                                <td>
                                    <?php echo e($user->id ?? ''); ?>

                                </td>
                                <td>
                                    <?php echo e($user->name ?? ''); ?>

                                </td>
                                <td>
                                    <?php echo e($user->email ?? ''); ?>

                                </td>
                                <!--<td>
                                        <?php echo e($user->email_verified_at ?? ''); ?>

                                    </td>-->
                                <td>
                                    <?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge badge-info"><?php echo e($item->title); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user_show')): ?>
                                            <a class="btn btn-xs btn-primary"
                                                href="<?php echo e(route('admin.users.show', $user->id)); ?>">
                                                <!--<?php echo e(trans('global.view')); ?> -->
                                                <i class="fi fi-br-eye"></i>
                                            </a>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user_edit')): ?>
                                            <a class="btn btn-xs btn-info" href="<?php echo e(route('admin.users.edit', $user->id)); ?>">
                                                <!-- <?php echo e(trans('global.edit')); ?>  -->
                                                <i class="fi fi-br-list"></i>
                                            </a>
                                        <?php endif; ?>


                                        <?php if($user->is_blocked): ?>
                                            <!-- Unblock Button -->
                                            <form action="<?php echo e(route('admin.users.unblock', $user->id)); ?>" method="POST" style="display: inline-block;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <button type="submit" class="btn btn-xs btn-warning">
                                                    <i class="fi fi-br-ban de-active"></i> Unblock
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <!-- Block Button -->
                                            <form action="<?php echo e(route('admin.users.block', $user->id)); ?>" method="POST" style="display: inline-block;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <button type="submit" class="btn btn-xs btn-secondary">
                                                    <i class="fi fi-br-ban de-active"></i> Block
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user_delete')): ?>
                                            <form action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" method="POST"
                                                onsubmit="return confirm('<?php echo e(trans('global.areYouSure')); ?>');"
                                                style="display: inline-block;">
                                                <input type="hidden" name="_method" value="DELETE">
                                                <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">

                                                <button input type="submit" class="btn btn-xs btn-danger" value="">
                                                    <i class="fi fi-br-trash"></i> </button>

                                                <!-- need to add below icon insted od delete text -->
                                                <!-- <i class="fa-regular fa-trash-can"></i> -->
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>
    <script src="<?php echo e(asset('css/vendor/global/global.min.js')); ?>"></script>
   <script>
    $(function () {
        let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user_delete')): ?>
            let deleteButtonTrans = '<?php echo e(trans('global.datatables.delete')); ?>'
            let deleteButton = {
                text: deleteButtonTrans,
                url: "<?php echo e(route('admin.users.massDestroy')); ?>",
                className: 'btn-danger',
                action: function (e, dt, node, config) {
                    let ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
                        return $(entry).data('entry-id')
                    })

                    if (ids.length === 0) {
                        alert('<?php echo e(trans('global.datatables.zero_selected')); ?>')
                        return
                    }

                    if (confirm('<?php echo e(trans('global.areYouSure')); ?>')) {
                        $.ajax({
                            headers: { 'x-csrf-token': _token },
                            method: 'POST',
                            url: config.url,
                            data: { ids: ids, _method: 'DELETE' }
                        }).done(function () {
                            location.reload()
                        })
                    }
                }
            }
            dtButtons.push(deleteButton)
        <?php endif; ?>

        $.extend(true, $.fn.dataTable.defaults, {
            order: [[1, 'desc']],
            pageLength: 100,
        })

        $('.datatable-User:not(.ajaxTable)').each(function () {
            if (!$.fn.DataTable.isDataTable(this)) {
                $(this).DataTable({
                    buttons: dtButtons
                })
            }
        })

        $('a[data-toggle="tab"]').on('shown.bs.tab', function () {
            $($.fn.dataTable.tables(true)).DataTable().columns.adjust()
        })
    })
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/users/index.blade.php ENDPATH**/ ?>