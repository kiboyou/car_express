<?php if($varmodele->onFirstPage()): ?>
    <button class="pre" disabled>
        << </button>
        <?php else: ?>
            <a href="<?php echo e($varmodele->previousPageUrl()); ?>"><button class="pre">
                    << </button></a>
<?php endif; ?>

<?php if($varmodele->hasMorePages()): ?>
    <a href="<?php echo e($varmodele->nextPageUrl()); ?>"><button class="post"> >> </button></a>
<?php else: ?>

    <button class="post" disabled>>></button>
<?php endif; ?>
<?php /**PATH /var/www/html/resources/views/components/pagination.blade.php ENDPATH**/ ?>