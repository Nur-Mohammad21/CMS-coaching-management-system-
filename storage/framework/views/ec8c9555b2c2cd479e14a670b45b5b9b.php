
<a href= "<?php echo e(route('admin.course.edit-course')); ?>" class="btn <?php echo e(Route::is('admin.course.edit-course') ? 'btn-primary' : 'btn-success'); ?>">Add/Edit Course Content</a>

<a href= "<?php echo e(route('admin.live-video.index')); ?>" class="btn <?php echo e(Route::is('admin.live-video.index') ? 'btn-primary' : 'btn-success'); ?>">Add Live Video</a>

<a href= "<?php echo e(route('admin.chapters.index')); ?>" class="btn <?php echo e(Route::is('admin.chapters.index') ? 'btn-primary' : 'btn-success'); ?>">Add Chapter</a>

<a href= "<?php echo e(route('admin.pdf.all-pdf',['type'=>'lecture-notes'])); ?>"
   class="btn <?php echo e(request()->segment(3) == 'lecture-notes' ? 'btn-primary' : 'btn-success'); ?>">PDF Lecture Notes</a>
   
<a href= "<?php echo e(route('admin.pdf.all-pdf',['type'=>'cq-questions'])); ?>"
   class="btn <?php echo e(request()->segment(3) == 'cq-questions'  ? 'btn-primary' : 'btn-success'); ?>">PDF CQ Questions</a>
 
<a href= "<?php echo e(route('admin.pdf.all-pdf',['type'=>'cq-questions-solve'])); ?>"
   class="btn <?php echo e(request()->segment(3) == 'cq-questions-solve' ? 'btn-primary' : 'btn-success'); ?>">PDF CQ Questions Solve</a>

<a href= "<?php echo e(route('admin.pdf.all-pdf',['type'=>'pdf-questions'])); ?>"
   class="btn <?php echo e(request()->segment(3) == 'pdf-questions' ? 'btn-primary' : 'btn-success'); ?>">PDF Questions</a>
   
<a href= "<?php echo e(route('admin.pdf.all-pdf',['type'=>'pdf-questions-solve'])); ?>"
   class="btn <?php echo e(request()->segment(3) == 'pdf-questions-solve'  ? 'btn-primary' : 'btn-success'); ?>">PDF Questions Solve</a>
  
<a href= "<?php echo e(route('admin.pdf.all-pdf',['type'=>'omr-form-essentials'])); ?>"
   class="btn <?php echo e(request()->segment(3) == 'omr-form-essentials' ? 'btn-primary' : 'btn-success'); ?> mt-1 d-inline-block">Essentials</a>

<a href= "<?php echo e(route('admin.course-opinion.index')); ?>"
   class="btn <?php echo e(request()->segment(3) == 'course-opinion' ? 'btn-primary' : 'btn-success'); ?> mt-1 d-inline-block">Student Opinion</a>
 

<?php if(!Route::is('admin.course.edit-course')): ?>
    <a href= "<?php echo e(route('admin.pdf.pdf-create',[$type ?? ''])); ?>" class="btn btn-success float-end  mt-1 d-inline-block">Add <i class="mdi mdi-plus-circle"></i></a>
<?php endif; ?>

<?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/components/main/pdf_tabs.blade.php ENDPATH**/ ?>