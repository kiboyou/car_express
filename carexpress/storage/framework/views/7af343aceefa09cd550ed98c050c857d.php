<div>
    <img src="<?php echo e(asset('source/images/Ellipse 1.png')); ?>" alt="photo de profil" />
    <p><?php echo e(Auth::guard('personnel')->user()->username); ?></p>
</div>
<?php /**PATH /var/www/html/resources/views/includes/dashadminhead.blade.php ENDPATH**/ ?>