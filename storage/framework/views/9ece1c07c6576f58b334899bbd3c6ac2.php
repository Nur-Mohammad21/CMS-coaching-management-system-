<?php $__env->startSection('title',$title); ?>
<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1><?php echo e($title); ?></h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card border shadow">
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline-block">আমাদের কথা <span class="badge badge-success-lighten"></span></h3>
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <form action="<?php echo e(route('admin.setting.update')); ?>" method="post" class="col-6 mt-3 px-3">
                                <?php echo csrf_field(); ?>
                                <div class="card h-100 border border-dark">
                                    <div class="card-header bg-dark text-white">
                                        <h4>Our Message</h4>
                                    </div>
                                    <div class="card-body">
                                        <input type="hidden" name="types[]" value="our_youtube_message">
                                        <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'text','name'=>'our_youtube_message','value'=>get_setting('our_youtube_message'),'placeholder'=>'Input YouTube Video ID Here'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-dark btn-sm float-end">Submit</button>
                                    </div>
                                </div>
                            </form>
                            <form action="<?php echo e(route('admin.setting.update')); ?>" method="post" class="col-6 mt-3 px-3">
                                <?php echo csrf_field(); ?>
                                <div class="card h-100 border border-dark">
                                    <div class="card-header bg-dark text-white">
                                        <h4>Description</h4>
                                    </div>
                                    <div class="card-body">
                                        <input type="hidden" name="types[]" value="our_home_description">

                                        <!-- The toolbar will be rendered in this container. -->
                                        <div id="toolbar-container"></div>

                                        <!-- This container will become the editable. -->
                                        <div class="form-control" id="editor" style="border: 1px solid #ccced1; border-top: 0;">
                                            <?php echo get_setting('our_home_description'); ?>

                                        </div>

                                        <input type="hidden" name="our_home_description" id="our_home_description" value="<?php echo e(get_setting('our_home_description')); ?>">

                                         </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-dark btn-sm float-end">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        const hiddenInput = document.getElementById('our_home_description')
        DecoupledEditor
            .create( document.querySelector( '#editor' ) )
            .then( editor => {
                const toolbarContainer = document.querySelector( '#toolbar-container' );
                toolbarContainer.appendChild( editor.ui.view.toolbar.element );
                editor.model.document.on('change:data', () => {
                    // Update the hidden input field with the editor content
                    hiddenInput.value = editor.getData();
                });
            })
            .catch( error => {
                console.error( error );
            });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\voice\resources\views/backend/admin/pages/about/index.blade.php ENDPATH**/ ?>