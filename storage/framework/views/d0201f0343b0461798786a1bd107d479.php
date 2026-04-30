<div class="card h-100">
    <div class="text-center py-2 px-2">
      <h4 class="text-dark"><?php echo e($tutorial->title); ?></h4>
    </div>

    <iframe <?php echo $tutorial->video ?? ""; ?> allowfullscreen style="min-height: 300px;"></iframe>
</div>
<?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/v2/components/tutorial/tutorial.blade.php ENDPATH**/ ?>