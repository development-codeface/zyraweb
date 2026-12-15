<link rel="stylesheet" href="<?php echo e(asset('assets/css/home-speciality-search.css')); ?>">
<div id="home-speciality-search" class="kpu-home-speciality-search" hidden>
    <label for="home-speciality-query" class="visually-hidden">Search departments</label>
    <input id="home-speciality-query" class="kpu-home-speciality-search__input" type="search"
        placeholder="Search departments..." autocomplete="off" aria-controls="home-speciality-results">
    <ul id="home-speciality-results" class="kpu-home-speciality-search__results" aria-label="Departments">
        <?php $__currentLoopData = $departmentSpecialityUrls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $departmentName => $departmentUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="<?php echo e($departmentUrl); ?>"><?php echo e($departmentName); ?></a></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
    <p class="kpu-home-speciality-search__empty" role="status" hidden>No departments found.</p>
</div>
<script src="<?php echo e(asset('assets/js/home-speciality-search.js')); ?>" defer></script>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/partials/home-speciality-search.blade.php ENDPATH**/ ?>