<?php $__env->startSection('title', 'Profile'); ?>
<?php $__env->startSection('student_content'); ?>
<?php
$user = auth()->user();
?>
<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Profile Details</h3>
                <p class="mb-0">
                    You have full control to manage your own account setting.
                </p>
                <div class="d-flex gap-3 float-end">
                    <a href="<?php echo e(route('student.profile.edit',$user->id)); ?>" class="btn btn-outline-secondary btn-sm float-end">Edit Profile</a>
                    <a href="<?php echo e(route('student.manage-account')); ?>" class="btn btn-outline-secondary btn-sm float-end">Manage Account</a>
                </div>
            </div>
            <div class="card-body">
                <div>
                    <h4 class="mb-0">Personal Details</h4>
                    <p class="mb-4">
                        Here your personal information and address.
                    </p>
                    <form class="row gx-3">
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Email</h4>
                            <p><?php echo e($user->email ?? 'example@mail.com'); ?></p>
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Full Name</h4>
                            <p><?php echo e($user->name ?? 'User Name'); ?></p>
                        </div>
                        <?php if(!empty($user->gender)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Gender</h4>
                            <p><?php echo e($user->gender == 'male' ? 'Male' : ''); ?></p>
                            <p><?php echo e($user->gender == 'female' ? 'Female' : ''); ?></p>
                            <p><?php echo e($user->gender == 'others' ? 'Others' : ''); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($user->blood_group)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Blood Group</h4>
                            <p><?php echo e($user->blood_group ?? 'Blood Group'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user->phone)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Contact No (আপনার ফোন নাম্বার)</h4>
                            <p><?php echo e($user->phone ?? '01* *** ** ***'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user->others_phone)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Others Contact No (অন্য ফোন নাম্বার)</h4>
                            <p><?php echo e($user->others_phone ?? '01* *** ** ***'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user->father_name)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Father’s Name (বাবার নাম)</h4>
                            <p><?php echo e($user->father_name ?? '01* *** ** ***'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user->mother_name)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Mother’s Name (মায়ের নাম)</h4>
                            <p><?php echo e($user->mother_name ?? '01* *** ** ***'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user->house)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">House No / Village (বাড়ির নাম্বার / গ্রামের নাম )</h4>
                            <p><?php echo e($user->house ?? 'House No / Village (বাড়ির নাম্বার / গ্রামের নাম )'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user->post_office)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Post Office ( পোস্ট অফিস )</h4>
                            <p><?php echo e($user->post_office ?? 'Post Office ( পোস্ট অফিস )'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user->thana)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your Thana(আপনার থানা)</h4>
                            <p><?php echo e($user->thana ?? 'Your thana name'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user->district)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your District (আপনার জেলা)</h4>
                            <p><?php echo e($user->district ?? 'Your district name'); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($user->institute)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Name of School(আপনার স্কুলের নাম)</h4>
                            <p><?php echo e($user->institute ?? 'Name of School'); ?></p>
                        </div>
                        <?php endif; ?>


                        <?php if(!empty($user->college)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Name of College(আপনার কলেজের নাম)</h4>
                            <p><?php echo e($user->college ?? 'Name of College'); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($user->university)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Name Of Your University (আপনার বিশ্ববিদ্যালয়ের নাম)</h4>
                            <p><?php echo e($user->university ?? 'Name Of Your University'); ?></p>
                        </div>
                        <?php endif; ?>

                       <?php if(!empty($user->national_id)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your NID Number ( জাতীয় পরিচয়পত্রের নাম্বার)</h4>
                            <p><?php echo e($user->national_id ?? ''); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($user->nationality)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your Nationality (আপনার জাতীয়তা)</h4>
                            <p><?php echo e($user->nationality ?? ''); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($user->dob)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Date Of Birth</h4>
                            <p><?php echo e($user->dob->format('d-M-Y') ?? 'Date Of Birth'); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($user->ambition)): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Your Ambition in Life ( জীবনে কি হতে চাও)</h4>
                            <p><?php echo e($user->ambition ?? 'ambition'); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php
                        $extracurricularActivities = App\Models\ExtracurricularActivities::where('user_id', auth()->id())->get();
                        ?>
                        <?php if(isset($extracurricularActivities)): ?>
                        <?php if($extracurricularActivities->count() > 0): ?>
                        <div class="mb-3 col-12 col-md-6">
                            <h4 class="text-muted fw-bold">Extracurricular Activities</h4>
                            <?php $__currentLoopData = $extracurricularActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $extracurricularActivitie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="#" class="btn btn-sm btn-primary mt-3"><?php echo e($extracurricularActivitie->extracurricular_activities); ?></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.pages.student.layout.student_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/v2/pages/student/profile/profile.blade.php ENDPATH**/ ?>