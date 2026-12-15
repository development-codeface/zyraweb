<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-header">
            <?php echo e(trans('cruds.role.title_singular')); ?> <?php echo e(trans('global.list')); ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role_create')): ?>
                <div class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success" href="<?php echo e(route('admin.roles.create')); ?>">
                            <i class="fi fi-br-plus-small mr_5"></i> <?php echo e(trans('global.add')); ?>

                            <?php echo e(trans('cruds.role.title_singular')); ?>

                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Role">
                    <thead>
                        <tr>
                            <th width="10">

                            </th>
                            <th>
                                <?php echo e(trans('cruds.role.fields.id')); ?>

                            </th>
                            <th>
                                <?php echo e(trans('cruds.role.fields.title')); ?>

                            </th>
                            <th>
                                <?php echo e(trans('cruds.role.fields.permissions')); ?>

                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr data-entry-id="<?php echo e($role->id); ?>">
                                <td>

                                </td>
                                <td>
                                    <?php echo e($role->id ?? ''); ?>

                                </td>
                                <td>
                                    <?php echo e($role->title ?? ''); ?>

                                </td>
                                <td>
                                    <?php $__currentLoopData = $role->permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge badge-info"><?php echo e($item->title); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>
                                <td>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role_show')): ?>
                                        <a class="btn btn-xs btn-primary" href="<?php echo e(route('admin.roles.show', $role->id)); ?>">
                                            <i class="fi fi-br-eye"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role_edit')): ?>
                                        <a class="btn btn-xs btn-info" href="<?php echo e(route('admin.roles.edit', $role->id)); ?>">
                                            <i class="fi fi-br-list"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role_delete')): ?>
                                        <form action="<?php echo e(route('admin.roles.destroy', $role->id)); ?>" method="POST"
                                            onsubmit="return confirm('<?php echo e(trans('global.areYouSure')); ?>');"
                                            style="display: inline-block;">
                                            <?php echo method_field('DELETE'); ?>
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-xs btn-danger">
                                                <i class="fi fi-br-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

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
    <script>
        $(function() {

            // Clone default buttons
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)

            // ❌ Remove built-in Select / Deselect buttons
            dtButtons = dtButtons.filter(btn => {
                return btn.extend !== 'selectAll' && btn.extend !== 'selectNone'
            })

            // ✅ Single Toggle Button
            let toggleSelectButton = {
                text: 'Select all',
                className: 'btn buttons-select-all btn-primary',
                action: function(e, dt, node) {

                    let total = dt.rows({
                        search: 'applied'
                    }).count()
                    let selected = dt.rows({
                        selected: true
                    }).count()

                    if (selected === total) {
                        dt.rows().deselect()
                        node.text('Select all')
                    } else {
                        dt.rows({
                            search: 'applied'
                        }).select()
                        node.text('Deselect all')
                    }
                }
            }

            // Add button as FIRST button
            dtButtons.unshift(toggleSelectButton)

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role_delete')): ?>
                let deleteButton = {
                    text: '<?php echo e(trans('global.datatables.delete')); ?>',
                    url: "<?php echo e(route('admin.roles.massDestroy')); ?>",
                    className: 'btn btn-danger',
                    action: function(e, dt) {

                        let ids = $.map(dt.rows({
                            selected: true
                        }).nodes(), function(entry) {
                            return $(entry).data('entry-id')
                        })

                        if (ids.length === 0) {
                            alert('<?php echo e(trans('global.datatables.zero_selected')); ?>')
                            return
                        }

                        if (confirm('<?php echo e(trans('global.areYouSure')); ?>')) {
                            $.ajax({
                                headers: {
                                    'x-csrf-token': _token
                                },
                                method: 'POST',
                                url: "<?php echo e(route('admin.roles.massDestroy')); ?>",
                                data: {
                                    ids: ids,
                                    _method: 'DELETE'
                                }
                            }).done(() => location.reload())
                        }
                    }
                }
                dtButtons.push(deleteButton)
            <?php endif; ?>

            if ($.fn.DataTable.isDataTable('.datatable-Role:not(.ajaxTable)')) {
                $('.datatable-Role:not(.ajaxTable)').DataTable().destroy();
            }

            let table = $('.datatable-Role:not(.ajaxTable)').DataTable({
                buttons: dtButtons,
                order: [
                    [1, 'desc']
                ],
                pageLength: 100,
                select: {
                    style: 'multi'
                }
            });


            // 🔄 Sync button text on manual select
            table.on('select deselect', function() {
                let total = table.rows({
                    search: 'applied'
                }).count()
                let selected = table.rows({
                    selected: true
                }).count()

                table.button(0).text(
                    selected === total ? 'Deselect all' : 'Select all'
                )
            });

        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/roles/index.blade.php ENDPATH**/ ?>