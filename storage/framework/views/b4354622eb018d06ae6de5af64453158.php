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
        <div class="col-8">
            <form action="<?php echo e(route('admin.teacher.update',$teacher->id)); ?>" method="post" enctype="multipart/form-data" class="card border shadow">
                <?php echo csrf_field(); ?>
                <?php echo method_field('put'); ?>
                <div class="card-header text-white bg-dark">
                    <h3 class="header-title d-inline"><?php echo e($title); ?></h3>
                    <a href="<?php echo e(url()->previous()); ?>" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                    <button type="submit" class="btn btn-success btn-sm d-inline-block float-end" style="margin-right: 10px;"><i class="mdi mdi-content-save"></i> Save Teacher </button>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Image ( W-255 by H-170 ) <span class="text-danger font-weight-bold">*</span></label>
                        <div class="col-9">
                            <input type="file" class="form-control" placeholder="Teacher Image" name="image">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Full Name <span class="text-danger font-weight-bold"> * </span></label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Teacher full name" name="name" value="<?php echo e($teacher->name ?? ''); ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label"> University <span class="text-danger font-weight-bold">*</span></label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Line 2 teacher information" name="line2" value="<?php echo e($teacher->line2 ?? ''); ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label"> College </label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Line 3 teacher information" name="line3" value="<?php echo e($teacher->line3 ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label"> Profession</label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Line 5 teacher information" name="line5" value="<?php echo e($teacher->line5 ?? ""); ?>">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Facebook Page URL</label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Teacher facebook page url" name="fb_page" value="<?php echo e($teacher->fb_page ?? ""); ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Youtube Channel</label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Youtube channel" name="youtube_channel" value="<?php echo e($teacher->youtube_channel ?? ""); ?>">
                        </div>
                    </div>


                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label"> Year Of Experience </label>
                        <div class="col-9">
                            <input type="number" class="form-control" placeholder="Year Of Experience" name="experience_year" value="<?php echo e($teacher->experience_year ?? ""); ?>">
                        </div>
                    </div>




                </div>
            </form>
        </div>
        <div class="col-4">
            <img class="img-fluid" src="<?php echo e(asset($teacher->image) ?? defaultImage()); ?>" alt="<?php echo e($teacher->name ??"Teacher Name"); ?>">
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>




<?php $__env->startSection('script'); ?>
<script>
    const hiddenInput = document.getElementById('description')
    DecoupledEditor
        .create(document.querySelector('#description_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#description-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInput.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });


    const hiddenInputEducations = document.getElementById('educations')
    DecoupledEditor
        .create(document.querySelector('#educations_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#educations-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputEducations.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });



    const hiddenInputTeaching = document.getElementById('teaching')
    DecoupledEditor
        .create(document.querySelector('#teaching_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#teaching-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputTeaching.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });

    const hiddenInputProfessional = document.getElementById('professional')
    DecoupledEditor
        .create(document.querySelector('#professional_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#professional-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputProfessional.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });


    const hiddenInputResearch = document.getElementById('research')
    DecoupledEditor
        .create(document.querySelector('#research_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#research-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputResearch.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });


    const hiddenInputSkills = document.getElementById('skills')
    DecoupledEditor
        .create(document.querySelector('#skills_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#skills-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputSkills.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });

    const hiddenInputExtracurricular = document.getElementById('extracurricular')
    DecoupledEditor
        .create(document.querySelector('#extracurricular_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#extracurricular-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputExtracurricular.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });


    const hiddenInputAwards = document.getElementById('awards')
    DecoupledEditor
        .create(document.querySelector('#awards_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#awards-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputAwards.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });

    const hiddenInputExperience = document.getElementById('experience')
    DecoupledEditor
        .create(document.querySelector('#experience_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#experience-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputExperience.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });

    const hiddenInputBooks = document.getElementById('books')
    DecoupledEditor
        .create(document.querySelector('#books_editor'))
        .then(editor => {
            const toolbarContainer = document.querySelector('#books-policy');
            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
            editor.model.document.on('change:data', () => {
                // Update the hidden input field with the editor content
                hiddenInputBooks.value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/admin/pages/teacher/edit.blade.php ENDPATH**/ ?>