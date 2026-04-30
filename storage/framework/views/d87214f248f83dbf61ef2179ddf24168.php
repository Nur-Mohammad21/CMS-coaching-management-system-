<?php $__env->startSection('title',$title); ?>
<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card bg-dark text-white border shadow text-center">
                    <div class="card-body">
                        <h1><?php echo e($title); ?></h1>
                        <h4>Course : <?php echo e($course->title ?? ''); ?></h4>
                        <h6 class="text-capitalize">filup all input field carefully</h6>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <form action="<?php echo e(route('admin.course-details.update',$course->id)); ?>" method="post" enctype="multipart/form-data" class="card border shadow">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('put'); ?>
                    <div class="card-header text-white bg-dark">
                        <h3 class="header-title d-inline"><?php echo e($title); ?></h3>
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>


                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="mb-3">
                                    <label for="projectname" class="form-label">Course Title</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'text','name'=>'title','value'=>$course->title ??""], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label"> কোর্সটি করছেন </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'total_course_students','placeholder'=>'জন','value'=>optional($course->courseDetails)->total_course_students], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label">কোর্স সাবস্ক্রিপশন এর মেয়াদঃ </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'text','name'=>'course_duration','placeholder'=>'dd mmm yyyy','value'=>optional($course->courseDetails)->course_duration], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label">রেকর্ডেড ক্লাস ভিভিও সংখ্যা </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'recorded_class_video','placeholder'=>'টি','value'=>optional($course->courseDetails)->recorded_class_video], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label"> মোট ক্লাস ঘণ্টা </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'total_class_hours','placeholder'=>'ঘণ্টা','value'=>optional($course->courseDetails)->total_class_hours], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label"> ক্লাস কি ওয়েব অ্যাপ এ রেকর্ড করে সাজানো থাকবে </label>
                                    <!-- Custom Switch -->
                                    <div class="form-check form-switch">
                                        <input type="checkbox" name="class_recorded" <?php echo e(optional($course->courseDetails)->class_recorded ? 'checked' :''); ?> class="form-check-input" id="customSwitch1">
                                        <label class="form-check-label" for="customSwitch1">Yes For Recorded</label>
                                    </div>
                                </div>


                                <div class="mb-3">
                                    <label for="projectname" class="form-label">লাইভ ক্লাস সংখ্যা </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'live_classes','placeholder'=>'টি','value'=>optional($course->courseDetails)->live_classes], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label">লাইভ ক্লাস এর সময় </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'text','name'=>'live_class_time','placeholder'=>'শনি , সোম , বুধ রাত ৯.০০ টা','value'=>optional($course->courseDetails)->live_class_time], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label"> লাইভ ক্লাস কিভাবে হবে  </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'text','name'=>'live_class_method','placeholder'=>' ওয়েবঅ্যাপ ও ফেসবুক ','value'=>optional($course->courseDetails)->live_class_method ??""], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label"> M.C.Q পরীক্ষা সংখ্যা </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'mcq_exams','placeholder'=>'টি','value'=>optional($course->courseDetails)->mcq_exams], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label"> সাপ্তাহিক পরীক্ষা সংখ্যা </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'weekly_exams','placeholder'=>'টি','value'=>optional($course->courseDetails)->weekly_exams], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="projectname" class="form-label"> পেপার ফাইনাল পরীক্ষা সংখ্যা </label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'paper_final_exams','placeholder'=>'টি','value'=>optional($course->courseDetails)->paper_final_exams], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">কোর্স এর বিস্তারিত বিবরন</label>
                                    
                                    <div id="toolbar-course"></div>
                                    <div class="form-control" id="course-editor" style="border: 1px solid #ccced1; border-top: 0;">
                                        <?php echo $course->courseDetails->course_description ??""; ?>

                                    </div>
                                    <input type="hidden" name="course_description" id="course_description" value="<?php echo e(get_setting('course_description')); ?>">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label text-dark">Course Cover Image (W-1350 by H-350)</label>
                                    <input type="file" name="image" class="form-control dropify" data-default-file="<?php echo e(asset(optional($course->courseDetails)->image)); ?>" />
                                </div>
                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label text-dark">Course Thumbnail ( W-257 by H-220 )</label>
                                    <input type="file" name="course_image" class="form-control dropify" data-default-file="<?php echo e(asset($course->image)); ?>" />
                                </div>

                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label text-dark">Image for Social media sharing ( W-1200 by H-600 )</label>
                                    <input type="file" name="social_image" class="form-control dropify" data-default-file="<?php echo e(asset($course->social_image)); ?>" />
                                </div>
                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label">Select Available Tag <span class="text-danger">*</span></label>
                                    <!-- Multiple Select -->
                                    <select class="select2 form-control select2 border border-secondary" name="tag_id" data-toggle="select2" data-placeholder="Select Course Category">
                                        <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($tag->id); ?>" <?php echo e($course->tag_id == $tag->id ? "selected" : ' '); ?>><?php echo e($tag->name ?? ''); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label">Select Category <span class="text-danger">*</span></label>
                                    <!-- Multiple Select -->
                                    <select class="select2 form-control select2 border border-secondary" name="category_id" data-toggle="select2" data-placeholder="Select Course Category">
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($category->id); ?>" <?php echo e($course->category_id == $category->id ? 'selected' : ''); ?>><?php echo e($category->name ?? ''); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>


                                <div class="mb-3 position-relative">
                                    <label for="project-overview" class="form-label">কোর্স এর শিক্ষক এর নাম ও বর্ণনাঃ (Can Choose Multiple) <span class="text-danger">*</span></label>
                                    <!-- Multiple Select -->
                                    <select class="select2 form-control select2-multiple border border-secondary" name="teachers_id[]" data-toggle="select2" multiple="multiple" data-placeholder="Select Course Teacher">
                                        <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($teacher->id); ?>"
                                                <?php $__currentLoopData = $course->teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php echo e($id->id == $teacher->id ? 'selected' : ''); ?>

                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            ><?php echo e($teacher->name ?? ''); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <!-- Date View -->
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Add Facebook Private Discussion Group Link <code>https://www.example.com</code></label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'url','name'=>'fb_private_discussion_group','placeholder'=>'Insert the link of facebook private group','value'=>optional($course->courseDetails)->fb_private_discussion_group ?? ""], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Course Introduction Video Link / Url</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'text','name'=>'course_introduction_video','placeholder'=>'Input YouTube Video URL Here','value'=>optional($course->courseDetails)->course_introduction_video], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Regular Course Fee</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'regular_course_fee','value'=>$course->regular_course_fee], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Discount</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'discount_fee','value'=>$course->discount_fee], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>




                                <div class="mb-3 position-relative">
                                    <label class="form-label">Enrollment Validity (Months)</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'enrollment_validity','value'=>optional($course->courseDetails)->enrollment_validity], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="mb-3 position-relative">
                                    <label class="form-label">Maximum view permit per video</label>
                                    <?php echo $__env->make('backend.admin.components.form_element.input',['type'=>'number','name'=>'video_view_permit','placeholder'=>'View Permit','value'=>$course->courseDetails->video_view_permit ?? ""], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-dark btn-lg d-inline-block float-end" style="margin-right: 10px;">
                            <i class="mdi mdi-content-save"></i> Update Course </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    
    <?php $__env->startSection('script'); ?>
    <script>
        const hiddenInput = document.getElementById('course_description')
        DecoupledEditor
            .create( document.querySelector( '#course-editor' ) )
            .then( editor => {
                const toolbarContainer = document.querySelector( '#toolbar-course' );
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/pages/course_details/create.blade.php ENDPATH**/ ?>