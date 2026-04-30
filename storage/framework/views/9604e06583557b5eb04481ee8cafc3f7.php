<tr>
    <form action="<?php echo e(route('admin.slider.store')); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <th>
            <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','min'=>1,'name'=>'serial','placeholder'=>'Serial Number'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </th>
        <th>
            <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'file','name'=>'image','placeholder'=>'Slider Image'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </th>
        <th>
            <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'url','name'=>'link','placeholder'=>'Link'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </th>
        <th>
            <button type="submit" class="btn btn-success btn-sm"><i class="mdi mdi-check-bold"></i></button>
        </th>
    </form>
</tr>
<?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/admin/components/module/slider/create_form.blade.php ENDPATH**/ ?>