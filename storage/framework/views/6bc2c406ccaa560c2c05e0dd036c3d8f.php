 <style>
     .long-text {
         word-wrap: break-word;
         /* Allows breaking words */
         word-break: break-word;
         /* Adds compatibility */
         overflow-wrap: break-word;
         /* Ensures modern support */
         text-align: justify;
         /* Keeps the justification */
     }

 </style>

 <?php
$notifications = App\Models\Notification::orderBy('created_at', 'DESC')
    ->where('type', ['App\Notifications\StudentNotification'])
    ->take(7)
    ->get();

$latestNotificationId = auth()->user()->notifications
    ->where('type', 'App\Notifications\StudentNotification')
    ->first()?->id;
 ?>

 <li class="dropdown ms-2 d-inline-block position-static">
     <a class="btn btn-light btn-icon rounded-circle text-muted indicator indicator-primary" href="#" role="button" id="dropdownNotificationSecond" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
         <i class="fe fe-disc"> </i>
     </a>
     <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg position-absolute mx-3 my-5" aria-labelledby="dropdownNotificationSecond">
         <div>
             <div class="border-bottom px-3 pb-3 d-flex justify-content-between align-items-center">
                 <span class="h5 mb-0">Notice Board</span>
                 <a href="#" class="text-muted">
                     <span class="align-middle">
                         <i class="fe fe-airplay me-1"></i>
                     </span>
                 </a>
             </div>
             <?php if(auth()->user()->notifications->count() > 0): ?>
             <?php $__currentLoopData = auth()->user()->notifications->where('type', 'App\Notifications\StudentNotification'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

             <ul class="list-group list-group-flush" data-simplebar class="list-group list-group-flush" data-simplebar style="background-color:<?php echo e($notification->read_at == null ? '#E7F3FF' : ''); ?>; width: 100%; max-width: 600px; margin: auto; text-align: justify;">
                 <li class="list-group-item">
                     <div class="row">
                         <div class="col">
                             <a class="text-body" href="<?php echo e(route('student.notice.allnotice',['notificationId' => $notification->id])); ?>">

                                 <div class="d-flex">
                                     <?php if($notification->type == 'App\Notifications\StudentNotification'): ?>
                                     <img src="<?php echo e(asset('frontend/images/Ensiner_Admin_logo.png')); ?>" alt="" class="avatar-md rounded-circle">
                                     <?php endif; ?>

                                 <div class="ms-3 justify-content-center">
                                     <p style="margin-bottom: 0px !important;">
                                         <span class="fw-bold text-dark">Message From Ensiner</span>

                                     </p>
                                     <div class="long-text" style="text-align: justify !important;">

                                         <p class="text-dark" style="width: 100% !important; text-align: justify !important;"> <?php echo e(Str::limit($notification->data['message'],100)); ?></p>
                                     </div>
                                     <span class="fs-6 text-muted">
                                         <span>
                                             <span class="fe fe-watch text-success me-1"></span><?php echo e($notification->created_at->format("M d")); ?></span>
                                         <span class="ms-1"><?php echo e($notification->created_at->format("H:i A")); ?></span>
                                     </span>
                                 </div>
                         </div>
                         </a>
                     </div>
         </div>
 </li>
 </ul>
 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 <?php endif; ?>
 <div class="border-top text-center px-3 pt-3 pb-0 fw-bold text-primary">
    <a class="text-body text-primary" style="font-size: 20px !important; color: #3498c7" href="<?php echo e(route('student.notice.allnotice', ['notificationId' => $latestNotificationId])); ?>">See all Notice</a>
 </div>
 </div>
 </div>
 </li>
<?php /**PATH D:\xampp\htdocs\voice\resources\views/frontend/v2/components/nav/aleertnotifications.blade.php ENDPATH**/ ?>