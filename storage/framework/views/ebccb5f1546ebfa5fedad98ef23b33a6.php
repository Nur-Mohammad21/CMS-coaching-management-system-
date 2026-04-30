<!-- bundle -->
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/app.min.js"></script>

<!-- third party js -->
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/apexcharts.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/jquery-jvectormap-1.2.2.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/jquery-jvectormap-world-mill-en.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/jquery.dataTables.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/dataTables.bootstrap5.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/dataTables.responsive.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/responsive.bootstrap5.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/dataTables.buttons.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/buttons.bootstrap5.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/buttons.html5.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/buttons.flash.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/buttons.print.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/dataTables.keyTable.min.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/vendor/dataTables.select.min.js"></script>
<!-- third party js ends -->

<!-- demo app -->
<script src="<?php echo e(asset('/')); ?>backend/assets/js/pages/demo.datatable-init.js"></script>
<script src="<?php echo e(asset('/')); ?>backend/assets/js/pages/demo.dashboard.js"></script>
<script src="<?php echo e(asset('backend/assets/js/lib/dropify.js')); ?>"></script>

<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/froala-editor@latest/js/froala_editor.pkgd.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/decoupled-document/ckeditor.js"></script>
<?php echo $__env->yieldContent('script'); ?>
<script>

    //Website Context Menu
    <?php if(get_setting('website_context_menu')): ?>
        document.addEventListener('contextmenu', function(event) {
            event.preventDefault();
        });
    <?php endif; ?>



    //Setup Ajax Headers
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    //Dropify Image Viewer
    $('.dropify').dropify();

    //Set Course Id From Admin Course
    function setId(id) {
        $.post('<?php echo e(route('set-course-id')); ?>' , {course_id:id} , function (response) {
            $.NotificationApp.send("Success","Course Selected","top-right","green","Icon")
            console.log(response);
        });

    }

    //Show Delete Everyting Swal
    function deleteData(id) {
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


    function deleteCourseData() {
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
                document.getElementById('delete-form').submit();
            }
        })
    }




//     $('#dataTableBtn').DataTable({
//         dom: 'Bfrtip',
//         buttons: [
//             'excel', 'csv','print','copy'
//         ]
//     });

//     $('#dataTableBtnComplain').DataTable({
//     dom: 'Bfrtip',
//     buttons: [
//         'excel', 'csv', 'print', 'copy'
//     ],
//     order: [[6, 'desc']], // Here, 2 is the index of the 'updated_at' column
// });

$('#dataTableBtn').DataTable({
    dom: 'Bfrtip',
    buttons: [
        'excel', 'csv', 'print', 'copy'
    ],
    pageLength: 100, // Set the number of items per page to 100
});

$('#dataTableBtnComplain').DataTable({
    dom: 'Bfrtip',
    buttons: [
        'excel', 'csv', 'print', 'copy'
    ],
    order: [[6, 'desc']], // Sorting based on the 'updated_at' column
    pageLength: 100, // Set the number of items per page to 100
});


</script>
<?php /**PATH /home/marinevoyagebd/public_html/resources/views/backend/admin/includes/script.blade.php ENDPATH**/ ?>