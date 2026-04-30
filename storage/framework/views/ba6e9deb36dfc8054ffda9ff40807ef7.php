<?php
    use App\Models\Course;
    $courses = Course::where('is_delete',1)->with(['category:id,name','videos','chapters','exams','comments'])->latest()->orderBy('id','DESC')->get();
?>
<div class="row">
    <div class="col-12">
        <div class="card border shadow">
            <div class="card-header text-white bg-dark">
                <h3 class="header-title d-inline">Archive Course <span class="badge badge-success-lighten"><?php echo e($courses->count()); ?></span></h3>
            </div>
            <div class="card-body">

                <table id="dataTableBtn" class="table table-striped dt-responsive nowrap w-100 text-dark www">
                    <thead>
                    <tr>
                        <th style="width: 100px !important;">Course Title</th>
                        <th>Chapters</th>
                        <th>Class Video</th>
                        <th>Total video Min</th>
                        <th>Total Exam</th>
                        <th>Total View</th>
                        <th>Total Exam Held</th>
                        <th>Asked Question</th>
                        <th class="text-center">Action</th>
                        <th>Copy Status</th>
                     </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <?php
                         $chapterVideoDuration = \App\Models\Video::where('course_id',$course->id)->sum('duration');
                    ?>
                        <tr class="text-dark">
                            <td style="width: 20% !important;">
                                <div class="form-check form-radio-dark">
                                    <input type="radio" <?php echo e($course->id == courseId() ? 'checked' : ''); ?> name="course_id" id="course-<?php echo e($course->id); ?>" onclick="setId(<?php echo e($course->id); ?>)" class="form-check-input border border-dark">
                                    <label class="form-check-label fw-bolder" style="cursor: pointer;" for="course-<?php echo e($course->id); ?>"><?php echo e(optional($course)->title); ?></label>
                                </div>
                            </td>
                            <td><?php echo e($course->chapters->count() ?? 0); ?></td>
                            <td><?php echo e($course->videos->count() ?? 0); ?></td>
                            <td><?php echo e($chapterVideoDuration); ?></td>
                            <td><?php echo e($course->exams->count() ?? 0); ?></td>
                            <td><?php echo e($course->view_count ?? ''); ?></td>
                            <td>0</td>
                            <td><?php echo e($course->comments->count() ?? 0); ?></td>
                            <td>
                                <a href="#" class="btn text-white shadow
                                    <?php if($course->status == 'published'): ?>
                                    btn-success
                                    <?php elseif($course->status == 'pending'): ?>
                                    btn-warning
                                    <?php elseif($course->status == 'disable'): ?>
                                    btn-danger
                                    <?php else: ?>
                                    btn-dark
                                    <?php endif; ?>
                                 btn-sm text-capitalize"><?php echo e($course->status); ?></a>
                            </td>
                            <td>
                                <?php if($course->is_copy): ?>
                                    <span class="badge badge-dark-lighten">Copied Course <?php echo e($course->is_copy); ?></span>
                                <?php endif; ?>
                            </td>
                            
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/components/module/dashboard/dashboard_course_table_recycle.blade.php ENDPATH**/ ?>