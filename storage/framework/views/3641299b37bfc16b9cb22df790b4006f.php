

  <?php echo $__env->make('frontend.blog.bloginc.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  <?php echo $__env->yieldContent('blog'); ?>

  <?php echo $__env->make('frontend.blog.bloginc.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/blog/master.blade.php ENDPATH**/ ?>