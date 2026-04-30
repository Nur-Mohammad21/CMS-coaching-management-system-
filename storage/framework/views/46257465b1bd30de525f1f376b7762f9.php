<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<style>
    @media (max-width: 768px) {
        td {
            width: 100% !important;
            text-align: center;
            /* Adjust alignment if needed */
        }

        td {
            white-space: normal !important;
        }
    }

</style>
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

    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <form action="<?php echo e(route('admin.contact.destroy', $message->id)); ?>" method="POST" class="d-none" id="delete-form-<?php echo e($message->id); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
    </form>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="row">
        <div class="col-12">
            <div class="card border shadow">
                <div class="card-header text-white bg-dark">
                    <h3 class="header-title d-inline"> <?php echo e($title); ?> <span class="badge badge-success-lighten">
                            <?php echo e($messages->count()); ?></span></h3>
                    <a href="<?php echo e(route('admin.span.student.message')); ?>" class="btn btn-primary btn-sm float-end"> Span Message</a>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-danger btn-sm float-end"><i class="mdi mdi-arrow-left"></i> Go Back</a>
                </div>
                <div class="card-body table-responsive-sm table-responsive">
                    <form action="<?php echo e(route('admin.messages.bulkDelete')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <table id="dataTableBtn" class="table border border-dark table-bordered table-striped dt-responsive nowrap w-100 text-dark">
                            <thead>
                                <tr>
                                    <th style="width: 2%;">
                                        <input type="checkbox" id="select-all">
                                    </th>
                                    <th style="width: 2%;">#SL</th>
                                    <th style="width: 10%;">Name</th>
                                    <th style="width: 8%;">Email Address</th>
                                    <th style="width: 8%;">Ip</th>
                                    <th style="width: 8%;">Location</th>
                                    <th style="width: 15%;">Phone</th>
                                    <th style="width: 20%;">Topic</th>
                                    <th style="width: 5%;">Status</th>
                                    <th style="width: 50%;">Message</th>
                                    <th style="width: 2%;">Date</th>
                                    <th style="width: 10%;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <th style="width: 2%;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="selected_messages[]" value="<?php echo e($message->id); ?>">
                                        </div>
                                    </th>
                                    <td style="width: 2%;"><?php echo e($loop->iteration); ?></td>
                                    <td style="width: 10%;">
                                        <?php echo e($message->first_name ?? (' ' . ' ' . $message->first_name ?? ' ')); ?>

                                    </td>
                                    <td style="width: 10%;">
                                        <?php echo e($message->email ?? ''); ?>

                                    </td>
                                    <td style="width: 10%;">
                                        <?php echo e($message->ip_address ?? ''); ?>

                                    </td>
                                    <?php
                                    $showLication = json_decode($message->location);
                            
                                    ?>
                                    <td style="width: 10%;">
                                        <?php echo e($showLication->city ?? 'N/A'); ?> <br>
                                        <?php echo e($showLication->region ?? 'N/A'); ?> <br>
                                        <?php echo e($showLication->country ?? 'N/A'); ?> <br>
                                    <a target="_blank" href="https://www.google.com/maps?q=<?php echo e($showLication->loc ?? 'N/A'); ?>">  Show In Map </a>  <br>
                                    </td>
                                    <td style="width: 15%;">
                                        <?php echo e($message->phone ?? ''); ?>

                                    </td>
                                    <td style="width: 18%;">
                                        <?php echo e($message->topic ?? ''); ?>

                                    </td>
                                    <td style="width: 5%;">
                                        <?php if($message->status == 'published'): ?>
                                        <span class="text-danger">Unread</span>
                                        <?php else: ?>
                                        <span class="text-primary">Read</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="width: 20%;" class="justify-content-center text-wrap" style="word-wrap: break-word; word-break: break-all;">
                                        <?php echo e(\Illuminate\Support\Str::limit($message?->message, 50) ?? ''); ?>

                                    </td>
                                    <td style="width: 2%;">
                                        <?php echo e($message->created_at->format('d-M-Y')); ?><br><span class="text-primary">
                                            <?php echo e($message->created_at->format('h:i:s a')); ?>

                                    </td>
                                    <td style="width: 10%;">
                                       
                                        <a href="" id="replyStudentMessageView<?php echo e($message->id); ?>" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo e($message->id); ?>">View</a>

                                        
                                        <a href="javascript:void(0);" onclick="deleteSingleData(<?php echo e($message->id); ?>)" class="btn btn-sm btn-danger">Delete</a>
                                     
                                        
                                        <a href="#" id="replyStudentMessage<?php echo e($message->id); ?>" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModalReply<?php echo e($message->id); ?>">Reply</a>
                                       
                                    </td>
                                </tr>

                                <div class="modal fade" id="exampleModal<?php echo e($message->id); ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel<?php echo e($message->id); ?>">
                                                    Message Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div style="width : 90%; margin: auto;">
                                                <p class="justify-content-center" style="text-align: justify !important;"> <?php echo $message->message; ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="exampleModalReply<?php echo e($message->id); ?>" tabindex="-1" aria-labelledby="exampleModalReplyLabel<?php echo e($message->id); ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalReplyLabel<?php echo e($message->id); ?>">
                                                    Reply to Message</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                                            
                                            </div>
                                            <?php
                                                 $messagesText = App\Models\Contact::where('id',$message->id)->first();
                                            ?>
                                            <div class="modal-body">
                                                <p class="fw-bold text-primary">Student Message</p>
                                                <p style="text-align: justify;"> <?php echo $messagesText?->message; ?> </p>
                                                <!-- Form for replying to the message -->
                                                <form action="<?php echo e(route('admin.send.mail.student')); ?>" method="POST" enctype="multipart/form-data">
                                                    <?php echo csrf_field(); ?>
                                                    <div class="mb-12">
                                                        <label for="replyContent<?php echo e($message->id); ?>" class="form-label fw-bold">Your Reply</label>
                                                        <textarea class="form-control" id="replyContent<?php echo e($message->id); ?>" name="reply_content" rows="12" style="font-family: 'Courier New', Courier; background-color: #f9f9f9; border: 1px solid #ced4da; border-radius: 5px; padding: 1px; color: black !important; font-size: 17px !important;">
                                                              Thank you for contacting with Ensiner Educare .  We’ve received your message and appreciate you taking the time to reach out. This email serves as a warm welcome from our team. We truly value your message and are delighted to assist you. Our team is reviewing your inquiry, and we’ll get back to you as soon as possible.
                                                            </textarea>
                                                        <input type="hidden" name="messageId" value="<?php echo e($message->id); ?>">
                                                    </div>
                                                    <div class="mb-12">
                                                        <label for="" class="form-label">Attachment</label>
                                                        <input type="file" id="attachment<?php echo e($message->id); ?>" name="image" class="form-control">

                                                    </div>
                                                    <div id="imageContainerComplainReply<?php echo e($message->id); ?>" style="width: 100px; height: auto;">
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Send
                                                            Reply</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-danger">Delete Selected</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<script>


function deleteSingleData(id) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {

             
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }


    document.getElementById('select-all').addEventListener('click', function(event) {
        const checkboxes = document.querySelectorAll('.form-check-input');
        checkboxes.forEach(checkbox => {
            checkbox.checked = event.target.checked;
        });
    });

    $(document).on("click", "[id^=replyStudentMessage]", function(e) {
        e.preventDefault();
        const replyStudentMessage = $(this).attr("id").replace("replyStudentMessage", "");
        const url = "<?php echo e(route('admin.reply.student.message')); ?>"
        $(".submit_button").prop("type", "button");
        $.ajax({
            url: url
            , type: "get"
            , data: {
                'replyStudentMessage': replyStudentMessage
            }
            , success: function(data) {
                $("#videoComments").html('');
                $("#videoComments").html(data);
                $("#collapseFive").css("display", "block");
            }
            , error: function(err) {
                let error = err.responseJSON;
                $.each(error.errors, function(key, error) {
                    $(".submit_button").prop("type", "submit");
                    $(".error_" + key + "").html(error[0]);
                });
            }
        });
    });

    $(document).on("click", "[id^=replyStudentMessageView]", function(e) {
        e.preventDefault();
        const replyStudentMessage = $(this).attr("id").replace("replyStudentMessageView", "");
        const url = "<?php echo e(route('admin.reply.student.message')); ?>"
        $(".submit_button").prop("type", "button");
        $.ajax({
            url: url
            , type: "get"
            , data: {
                'replyStudentMessage': replyStudentMessage
            }
            , success: function(data) {
                $("#videoComments").html('');
                $("#videoComments").html(data);
                $("#collapseFive").css("display", "block");
            }
            , error: function(err) {
                let error = err.responseJSON;
                $.each(error.errors, function(key, error) {
                    $(".submit_button").prop("type", "submit");
                    $(".error_" + key + "").html(error[0]);
                });
            }
        });
    });


    $(document).on("change", "[id^=attachment]", function(event) {
        event.preventDefault();
        const file = event.target.files[0]; // Use 'event' consistently
        const textareaImageId = $(this).attr("id").replace("attachment", "");
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                // Create an image element and set its source
                const img = document.createElement('img');
                img.src = event.target.result;
                img.style.maxWidth = '100%'; // Adjust styling as needed
                img.style.height = 'auto';
                // Append the image to the container
                $('#imageContainerComplainReply' + textareaImageId).empty();
                $('#imageContainerComplainReply' + textareaImageId).append(img);
            };
            reader.readAsDataURL(file);
        }
    });

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\aaaaa\resources\views/backend/admin/pages/contact/index.blade.php ENDPATH**/ ?>