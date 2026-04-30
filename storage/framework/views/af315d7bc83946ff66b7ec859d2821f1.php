<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1><?php echo e($title); ?></h1>
                        <h6 class="text-capitalize">filup all input field carefully</h6>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <form action="<?php echo e(route('admin.course.store')); ?>" method="post" enctype="multipart/form-data"
                    class="card border shadow">
                    <?php echo csrf_field(); ?>
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline"><?php echo e($title); ?></h3>
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-danger btn-sm float-end"><i
                                class="mdi mdi-arrow-left"></i> Go Back</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="projectname" class="form-label">Course Title</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input', [
                                        'type' => 'text',
                                        'name' => 'title',
                                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">কোর্স এর বিস্তারিত বিবরন</label>
                                    <div id="toolbar-course"></div>
                                    <div class="form-control" id="course-editor"
                                        style="border: 1px solid #ccced1; border-top: 0;">
                                        <?php echo get_setting('course_description'); ?>

                                    </div>
                                    <input type="hidden" name="course_description" id="course_description"
                                        value="<?php echo e(get_setting('course_description')); ?>">

                                    
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Regular Course Fee</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input', [
                                        'type' => 'number',
                                        'name' => 'regular_course_fee',
                                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Discount</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input', [
                                        'type' => 'number',
                                        'name' => 'discount_fee',
                                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            </div>
                            
                            <div class="col-xl-6">
                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label text-dark">Course Cover Image (W-1350 by
                                        H-350)</label>
                                    <input type="file" name="image" class="form-control dropify"
                                        data-default-file="url_of_your_file" />
                                </div>
                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label text-dark">Course Thumbnail ( W-257 by
                                        H-220 )</label>
                                    <input type="file" name="course_image" class="form-control dropify"
                                        data-default-file="url_of_your_file" />
                                </div>
                                

                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-dark btn-lg d-inline-block float-end"
                            style="margin-right: 10px;">
                            <i class="mdi mdi-content-save"></i> Save Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        const hiddenInput = document.getElementById('course_description')
        DecoupledEditor
            .create(document.querySelector('#course-editor'))
            .then(editor => {
                const toolbarContainer = document.querySelector('#toolbar-course');
                toolbarContainer.appendChild(editor.ui.view.toolbar.element);
                editor.model.document.on('change:data', () => {
                    // Update the hidden input field with the editor content
                    hiddenInput.value = editor.getData();
                });
            })
            .catch(error => {
                console.error(error);
            });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\voice\resources\views/backend/admin/pages/course/create.blade.php ENDPATH**/ ?>