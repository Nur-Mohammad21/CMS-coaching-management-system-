  <section class="justify-content-center">
    <div class="container">
        <div class="row">
              <p class="success-title mb-2">
                    আমাদের <span>সাফল্য</span> গাঁথা
              </p>
              <div class="success-divider">
                  <span class="success-dot"></span>
              </div>
        </div>
        <div class="row">
            <!-- Video Container -->
            <!--<div class="col-md-6 mb-2">-->
            <!--    <img src="<?php echo e(asset($aboutImage->value)); ?>" alt="About Image" class="img-thumbnail" width="100%">-->

            <!--</div>-->
            <!-- Description Container -->
            <!--<div class="col-md-6 mcontent ">-->
            <!--    <div class="description-container" style="height: 100%; overflow-y: auto;">-->

            <!--        <p class="m-0 big-text "><?php echo get_setting('our_home_description'); ?></p>-->

            <!--    </div>-->
            <!--</div>-->
             <div class="container">
        <div class="owl-carousel student-carousel">

            <div class="student-card">
                <div class="student-img">
                    <img src="<?php echo e(asset('carousel/std1')); ?>" alt="Student 1">
                </div>
                <div class="student-info">
                    <h4>Rahim Ahmed</h4>
                    <p class="roll">Roll: 101</p>
                    <p class="college">Dhaka College</p>
                </div>
            </div>

            <!--<div class="student-card">-->
            <!--    <div class="student-img">-->
            <!--        <img src="<?php echo e(asset('assets/images/student2.jpg')); ?>" alt="Student 2">-->
            <!--    </div>-->
            <!--    <div class="student-info">-->
            <!--        <h4>Karim Hasan</h4>-->
            <!--        <p class="roll">Roll: 102</p>-->
            <!--        <p class="college">Rajuk College</p>-->
            <!--    </div>-->
            <!--</div>-->

            <!--<div class="student-card">-->
            <!--    <div class="student-img">-->
            <!--        <img src="<?php echo e(asset('assets/images/student3.jpg')); ?>" alt="Student 3">-->
            <!--    </div>-->
            <!--    <div class="student-info">-->
            <!--        <h4>Nusrat Jahan</h4>-->
            <!--        <p class="roll">Roll: 103</p>-->
            <!--        <p class="college">Viqarunnisa College</p>-->
            <!--    </div>-->
            <!--</div>-->

            <!--<div class="student-card">-->
            <!--    <div class="student-img">-->
            <!--        <img src="<?php echo e(asset('assets/images/student4.jpg')); ?>" alt="Student 4">-->
            <!--    </div>-->
            <!--    <div class="student-info">-->
            <!--        <h4>Mehedi Hasan</h4>-->
            <!--        <p class="roll">Roll: 104</p>-->
            <!--        <p class="college">Notre Dame College</p>-->
            <!--    </div>-->
            <!--</div>-->

            <!--<div class="student-card">-->
            <!--    <div class="student-img">-->
            <!--        <img src="<?php echo e(asset('assets/carousel/student5.jpg')); ?>" alt="Student 5">-->
            <!--    </div>-->
            <!--    <div class="student-info">-->
            <!--        <h4>Tanvir Islam</h4>-->
            <!--        <p class="roll">Roll: 105</p>-->
            <!--        <p class="college">Adamjee College</p>-->
            <!--    </div>-->
            </div>

        </div>
    </div>
        </div>
    </div>
</section>
<style>
    .success-title{
    font-size: clamp(24px, 4vw, 32px);
    font-weight: 700;
    text-align: center !important;
    color: #2c2c2c;
    margin-bottom: 14px;
}

.student-carousel-section {
    padding: 50px 0;
    background: #f9f9f9;
}

.student-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    transition: 0.3s ease;
    margin: 10px;
    text-align: center;
}

.student-card:hover {
    transform: translateY(-5px);
}

.student-img {
    width: 100%;
    height: 260px;
    overflow: hidden;
}

.student-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.student-info {
    padding: 20px 15px;
}

.student-info h4 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 8px;
    color: #222;
}

.student-info .roll {
    font-size: 15px;
    font-weight: 600;
    color: #e63946;
    margin-bottom: 5px;
}

.student-info .college {
    font-size: 15px;
    color: #555;
    margin-bottom: 0;
}

/* Owl nav */
.student-carousel .owl-nav {
    text-align: center;
    margin-top: 20px;
}

.student-carousel .owl-nav button.owl-prev,
.student-carousel .owl-nav button.owl-next {
    width: 42px;
    height: 42px;
    border-radius: 50% !important;
    background: #111 !important;
    color: #fff !important;
    font-size: 18px !important;
    margin: 0 6px;
}

.student-carousel .owl-nav button.owl-prev:hover,
.student-carousel .owl-nav button.owl-next:hover {
    background: #f4b400 !important;
    color: #000 !important;
}

.student-carousel .owl-dots {
    margin-top: 15px;
    text-align: center;
}

.student-carousel .owl-dots .owl-dot span {
    width: 10px;
    height: 10px;
    background: #ccc;
    display: block;
    border-radius: 50%;
    margin: 5px;
}

.student-carousel .owl-dots .owl-dot.active span {
    background: #f4b400;
}
</style>

<script>
    $('.student-carousel').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            576: {
                items: 2
            },
            992: {
                items: 3
            },
            1200: {
                items: 4
            }
        }
    });
</script><?php /**PATH C:\xampp\htdocs\marinevoyagebd\resources\views/frontend/v2/components/home/success_about_us.blade.php ENDPATH**/ ?>