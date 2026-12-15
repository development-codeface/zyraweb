<?php $__env->startSection('content'); ?>
    <!-- <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission_create')): ?>
        <div style="margin-bottom: 10px;" class="row">
                                <div class="col-lg-12">
                                    <a class="btn btn-success mb_30" href="<?php echo e(route('admin.permissions.create')); ?>">
                                        <?php echo e(trans('global.add')); ?> <?php echo e(trans('cruds.permission.title_singular')); ?>

                                    </a>
                                </div>
                            </div>
    <?php endif; ?> -->
    <div class="card">
        <div class="card-header">
            <?php echo e(trans('cruds.permission.title_singular')); ?> <?php echo e(trans('global.list')); ?>


            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission_create')): ?>
                <div style="margin-bottom: 10px;" class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success " href="<?php echo e(route('admin.permissions.create')); ?>">
                            <?php echo e(trans('global.add')); ?> <?php echo e(trans('cruds.permission.title_singular')); ?>

                        </a>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-Permission">
                    <thead>
                        <tr>
                            <th width="10">

                            </th>
                            <th>
                                <?php echo e(trans('cruds.permission.fields.id')); ?>

                            </th>
                            <th>
                                <?php echo e(trans('cruds.permission.fields.title')); ?>

                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr data-entry-id="<?php echo e($permission->id); ?>">
                                <td>

                                </td>
                                <td>
                                    <?php echo e($permission->id ?? ''); ?>

                                </td>
                                <td>
                                    <?php echo e($permission->title ?? ''); ?>

                                </td>
                                <td>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission_show')): ?>
                                        <a class="btn btn-xs btn-primary"
                                            href="<?php echo e(route('admin.permissions.show', $permission->id)); ?>">
                                            <?php echo e(trans('global.view')); ?>

                                        </a>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission_edit')): ?>
                                        <a class="btn btn-xs btn-info"
                                            href="<?php echo e(route('admin.permissions.edit', $permission->id)); ?>">
                                            <?php echo e(trans('global.edit')); ?>

                                        </a>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission_delete')): ?>
                                        <form action="<?php echo e(route('admin.permissions.destroy', $permission->id)); ?>" method="POST"
                                            onsubmit="return confirm('<?php echo e(trans('global.areYouSure')); ?>');"
                                            style="display: inline-block;">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                                            <input type="submit" class="btn btn-xs btn-danger"
                                                value="<?php echo e(trans('global.delete')); ?>">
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

            // ✅ Single Select / Deselect toggle button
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

            // Add toggle button FIRST
            dtButtons.unshift(toggleSelectButton)

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission_delete')): ?>
                let deleteButton = {
                    text: '<?php echo e(trans('global.datatables.delete')); ?>',
                    url: "<?php echo e(route('admin.permissions.massDestroy')); ?>",
                    className: 'btn btn-danger',
                    action: function(e, dt, node, config) {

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
                                url: config.url,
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

            // Init DataTable
            // let table = $('.datatable-Permission:not(.ajaxTable)').DataTable({
            //     buttons: dtButtons,
            //     order: [
            //         [1, 'desc']
            //     ],
            //     pageLength: 100,
            //     select: {
            //         style: 'multi'
            //     }
            // })


            if ($.fn.DataTable.isDataTable('.datatable-Permission:not(.ajaxTable)')) {
                $('.datatable-Permission:not(.ajaxTable)').DataTable().destroy();
            }

            let table = $('.datatable-Permission:not(.ajaxTable)').DataTable({
                buttons: dtButtons,
                order: [
                    [1, 'desc']
                ],
                pageLength: 100,
                select: {
                    style: 'multi'
                }
            });

            // 🔄 Keep button text synced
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/permissions/index.blade.php ENDPATH**/ ?>