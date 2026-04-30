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
            <form action="<?php echo e(route('admin.teacher.store')); ?>" method="post" enctype="multipart/form-data" class="card border shadow">
                <?php echo csrf_field(); ?>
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
                            <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Full Name - Line One <span class="text-danger font-weight-bold"> * </span></label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Teacher full name" name="name">
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Line Two - University <span class="text-danger font-weight-bold">*</span></label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Line 2 teacher information" name="line2">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Line Three - College </label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Line 3 teacher information" name="line3">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Line Four - Ensiner Position And Subject </label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Line 4 teacher information" name="line4">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Line Five - Profession </label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Line 5 teacher information" name="line5">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Serial</label>
                        <div class="col-9">
                            <input type="number" class="form-control" placeholder="Teacher serial number" name="serial">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Facebook Page URL</label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Teacher facebook page url" name="fb_page">
                        </div>
                    </div>

                    
                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Youtube Channel</label>
                        <div class="col-9">
                            <input type="text" class="form-control" placeholder="Teacher youtube channel url" name="youtube_channel">
                        </div>
                    </div>


                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label"> Year Of Experience </label>
                        <div class="col-9">
                            <input type="number" class="form-control" placeholder="Year Of Experience" name="experience_year">
                        </div>
                    </div>


                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Total Students Taught </label>
                        <div class="col-9">
                            <input type="number" class="form-control" placeholder="Total Students Taught " name="students_taught">
                        </div>
                    </div>


                    <div class="row mb-3">
                        <label for="" class="col-3 col-form-label">Full Complete Courses:</label>
                        <div class="col-9">
                            <input type="number" class="form-control" placeholder="Full Complete Courses" name="full_complete_courses">
                        </div>
                    </div>



                </div>


                

                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">About Childhood and Youth</h3>
                    </div>
                    <div id="description-policy"></div>
                    <div class="form-control" id="description_editor" style="border: 1px solid #ccced1; border-top: 0;">
                    </div>
                    <input type="hidden" name="description" id="description" value="">
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Education Background</h3>
                    </div>
                    <div id="educations-policy"></div>
                    <div class="form-control" id="educations_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="educations" id="educations" value="">
                </div>


                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Teaching Experience</h3>
                    </div>
                    <div id="teaching-policy"></div>
                    <div class="form-control" id="teaching_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="teaching" id="teaching" value="">
                </div>


                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Professional Background</h3>
                    </div>
                    <div id="professional-policy"></div>
                    <div class="form-control" id="professional_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="professional" id="professional" value="">
                </div>


                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Research Area</h3>
                    </div>
                    <div id="research-policy"></div>
                    <div class="form-control" id="research_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="research" id="research" value="">
                </div>


                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Skills</h3>
                    </div>
                    <div id="skills-policy"></div>
                    <div class="form-control" id="skills_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="skills" id="skills" value="">
                </div>


                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Extracurricular Activities</h3>
                    </div>
                    <div id="extracurricular-policy"></div>
                    <div class="form-control" id="extracurricular_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="extracurricular" id="extracurricular" value="">
                </div>


                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Awards & Recognitions</h3>
                    </div>
                    <div id="awards-policy"></div>
                    <div class="form-control" id="awards_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="awards" id="awards" value="">
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Global & Cross-Cultural Experience</h3>
                    </div>
                    <div id="experience-policy"></div>
                    <div class="form-control" id="experience_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="experience" id="experience" value="">
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="d-inline-block">Books and Author</h3>
                    </div>
                    <div id="books-policy"></div>
                    <div class="form-control" id="books_editor" style="border: 1px solid #ccced1; border-top: 0;">

                    </div>
                    <input type="hidden" name="books" id="books" value="">
                </div>




            </form>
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

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/pages/teacher/create.blade.php ENDPATH**/ ?>