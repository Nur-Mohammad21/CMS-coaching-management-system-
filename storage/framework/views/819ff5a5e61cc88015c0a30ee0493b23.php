<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('style'); ?>
<style>
    .video-container {
        position: relative;
        padding-bottom: 56.25%;
        /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card border shadow">
            <div class="card-header text-white bg-dark">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                <h2 class="text-white text-center">Student Rating List</h2>
                <h5 class="text-center">Course : <?php echo e($course->title); ?></h5>
            </div>
            <div class="card-body">
                <div class="container">
                    <h2 class="text-center text-primary"> Select Course </h2>
                    <form action="<?php echo e(route('admin.course.select')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <div class="col-7">
                                <select class="form-select" id="exampleSelect" name="course_id" aria-label="Default select example">
                                    <option selected> Select Course </option>
                                    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($course->id); ?>" <?php echo e($course->id == $user->selected_course_id ? 'selected' : ''); ?>>
                                        <?php echo e($course->title); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-5 text-right">
                                <button class="btn btn-primary">Select</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <table id="dataTableBtn" class="table border border-dark table-bordered dt-responsive nowrap w-100 text-dark">
                                    <thead>
                                        <tr class="text-primary">
                                            <th scope="col">Student Name</th>
                                            <th scope="col">College</th>
                                            <th scope="col">Student ID</th>
                                            <th scope="col">Student Opinion </th>
                                            <th scope="col">Rating</th>
                                            <th scope="col">Created At</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if($rattings->count() > 0): ?>
                                        <?php $__currentLoopData = $rattings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $ratting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                        $user = App\Models\User::where('id',$ratting->user_id)->first();
                                        ?>
                                        <tr class="fw-bold">
                                            <td scope="col"><?php echo e($user?->name ?? ''); ?></td>
                                            <td scope="col"><?php echo e($user?->institute ?? ''); ?></td>
                                            <td scope="col"><?php echo e($user?->unique_id ?? ''); ?></td>
                                            <td scope="col" style="width: 30%;"> <a <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('Complain.Show')): ?> href="#" <?php endif; ?> id="replyStudentMessageView<?php echo e($ratting->id); ?>" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo e($ratting->id); ?>"> <?php echo e(\Illuminate\Support\Str::limit($ratting->review, 50) ?? ''); ?> </a> </td>

                                            <td scope="col"><?php echo e($ratting->rating); ?></td>

                                            <td scope="col"><?php echo e($ratting?->created_at->format('d-M-Y')); ?><br><span class="text-primary">
                                                    <?php echo e($ratting?->created_at?->format('h:i:s a')); ?></td>

                                            <th class="d-flex">

                                                
                                                <a onclick="deleteData(<?php echo e($ratting->id); ?>)"
                                                    class="btn btn-sm btn-danger">Delete</a>
                                                <form action="<?php echo e(route('admin.rating.destroy', $ratting->id)); ?>"
                                                    id="delete-form-<?php echo e($ratting->id); ?>" method="post" class="d-none">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                </form> &nbsp;



                                                



                                                <a href="" id="replyStudentMessageView<?php echo e($ratting->id); ?>" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo e($ratting->id); ?>">View</a>
                                            </th>
                                        </tr>

                                        <div class="modal fade" id="exampleModal<?php echo e($ratting->id); ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header text-center">
                                                        <h5 class="modal-title text-center" id="exampleModalLabel<?php echo e($ratting->id); ?>">
                                                            Student Opinion Detsils</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div style="width : 90%; margin: auto;">
                                                        <p class="justify-content-center" style="text-align: justify !important;"> <?php echo $ratting->review; ?></p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>





<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script>
    function adminReplayComment(id) {
        $("#adminReplayComment").modal('show')

        $("#commentId").val(id);
        $("#replayCommentForm").removeClass('d-none');
    }

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/pages/rating/index.blade.php ENDPATH**/ ?>