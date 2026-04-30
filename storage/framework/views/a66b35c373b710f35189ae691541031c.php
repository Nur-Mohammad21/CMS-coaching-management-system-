<?php
    use App\Models\Course;
   
    if(Auth::user()->permission_course_id != null){

        $seleceCourseId = json_decode(Auth::user()->permission_course_id);
    }
    
        
    if (Auth::user()->type == 'super_admin') {
        $courses = Course::where('is_delete',null)->where('status','published')->orWhere('status','pending')->with(['category:id,name','videos','courseEnrole','chapters','exams','comments'])->orderBy('id','DESC')->get();
    }else {
          if(Auth::user()->permission_course_id != null){
    
            $courses = Course::whereIn('id',$seleceCourseId)->where('is_delete',null)->where('status','published')->orWhere('status','pending')->with(['category:id,name','courseEnrole','videos','chapters','exams','comments'])->orderBy('id','DESC')->get();
         
    }
    }
  
?>
<div class="row">
    <div class="col-12">
        <div class="card border shadow">
            <div class="card-header text-white bg-dark">
                <?php if(isset($courses)): ?>
                <h3 class="header-title d-inline">All Course <span class="badge badge-success-lighten"> <?php echo e($courses->count()); ?></span></h3>
                <?php endif; ?>
            </div>
            <div class="card-body">

                <table id="dataTableBtn" class="table table-responsive table-striped dt-responsive nowrap w-100 text-dark www">
                   
                    <thead>
                    <tr>
                        <th style="width: 100px !important;">Course Title</th>
                        
                        
                        
                        <th>Total Student</th>
                        <th>Course Free</th>
                        <th>Discount</th>
                        
                        
                        
                     </tr>
                    </thead>
                   
                    <tbody>
                        <?php if(isset($courses)): ?>
                    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <?php
                         $chapterVideoDuration = \App\Models\Video::where('course_id',$course->id)->sum('duration');

                         $studentExams = \App\Models\StudentExam::where('course_id',$course->id)->count();
                    ?>
                        <tr class="text-dark">
                            <td style="width: 20% !important;">
                                <div class="form-check form-radio-dark">
                                    <input type="radio" <?php echo e($course->id == courseId() ? 'checked' : ''); ?> name="course_id" id="course-<?php echo e($course->id); ?>" onclick="setId(<?php echo e($course->id); ?>)" class="form-check-input border border-dark">
                                    <label class="form-check-label fw-bolder" style="cursor: pointer;" for="course-<?php echo e($course->id); ?>"><?php echo e(optional($course)->title); ?></label>
                                </div>
                            </td>
                            
                            
                            
                            
                            
                            
                            <td><?php echo e($course->courseEnrole->count() ?? 0); ?></td>
                            <td> <?php echo e($course->regular_course_fee ?? 0); ?> </td>
                            <td> <?php echo e($course->discount_fee ?? 0); ?> </td>
                            
                            
                            
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                        </tr>
                   
                    <tr>
                        No Course Seleve
                    </tr>
                    <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/components/module/dashboard/dashboard_course_table.blade.php ENDPATH**/ ?>