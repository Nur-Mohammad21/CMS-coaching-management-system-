<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>Testimonial Slider</title>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />

    <style>
        body {
            margin: 0;
            font-family: 'SolaimanLipi', sans-serif;
            background: #f3eeee;
        }

        .testimonial-section {
            text-align: center;
            padding: 50px 20px;
        }

        .testimonial-section h2 {
            font-size: 28px;
        }

        .testimonial-section h2 span {
            color: red;
        }

        .testimonial-section p {
            color: #666;
            margin-bottom: 30px;
        }

        .testimonial-section h6 {
            text-align: center;
            color: #777;
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 16px;
        }

        /* start dot */
        .success-divider {
            position: relative;
            width: 110px;
            height: 18px;
            margin: 8px auto 0;
        }

        .success-divider::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 2px;
            background: #e60000;
            transform: translateY(-50%);
        }

        .success-dot {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 30px;
            height: 8px;
            background: #e60000;
            border-radius: 20px;
            transform: translate(-50%, -50%);
        }

        /* end dot */

        .mySlider {
            width: 85%;
            margin: auto;
        }

        .testimonial-card {
            background: #e9e9e9;
            padding: 30px;
            position: relative;
            min-height: 420px;
            border-radius: 6px;
            text-align: left;
        }

        .testimonial-card img {
            width: 140px;
            height: 160px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
            margin: 0 auto 15px;
        }

        .testimonial-card h3 {
            color: #e60023;
            font-size: 18px;
            margin: 5px 0;
        }

        .testimonial-card h5 {
            font-size: 14px;
            color: #555;
            margin: 5px 0 10px;
        }

        .testimonial-card h4 {
            font-size: 14px;
            color: #555;
            margin: 5px 0 10px;
        }

        /* .quote {
            position: absolute;
            top: 15px;
            left: 15px;
            font-size: 50px;
            color: #e60023;
        } */
        .quote {
            position: relative;

            font-size: 35px;
            color: #e60023;
            margin: 5px 0;

            text-align: left;

        }

        .testimonial-card::after {
            content: "”";
            position: absolute;
            bottom: 15px;
            right: 15px;
            font-size: 50px;
            color: #e60023;
        }

        .read {
            color: orange;
            font-size: 14px;
            cursor: pointer;
        }

        .more-btn {
            margin-top: 30px;
            background: red;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        .btn-wrap {
            width: 85%;
            margin: 30px auto 0;
            text-align: right;
            /* 👈 ডান পাশে নিয়ে যাবে */
        }
    </style>
</head>

<body>

    <section class="testimonial-section">
        <h2>আমাদের <span>সফলতার গল্প</span></h2>
        <h6>শিক্ষার্থীদের মতামত</h6>
        <div class="success-divider">
            <span class="success-dot"></span>
        </div>

        <div class="swiper mySlider">
            <div class="swiper-wrapper">

                <!-- Card 1 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="quote">“</div>

                        <img src="<?php echo e(asset('public/carousel/std1.jpg')); ?>" alt="Student 1">

                        <h3>আয়াফাত সামির আবির</h3>
                        <h5>১ম ইউনিট (ঢাবি ২০২০-২১)</h5>

                        <p>
                            আমি আয়াফাত সামির আবির, ২০২০-২০২১ শিক্ষাবর্ষে ঢাকা বিশ্ববিদ্যালয়ে ভর্তি হই।
                            ঢাকা বিশ্ববিদ্যালয়ের গ ইউনিটে ১ম স্থান অর্জন করেছি । এর জন্য প্রথমেই হাজারো শুকরিয়া মহান
                            আল্লাহর প্রতি। আমি কৃতজ্ঞ আমার পরিবারের কাছে। নটরডেম কলেজ আমাকে এই অর্জনে ব্যাপক সাহায্য
                            করেছে । আমি বিশেষভাবে ধন্যবাদ জানাই VOYAGE কর্তৃপক্ষ ও VOYAGE এর সকল শিক্ষক মন্ডলীকে । ধন্যবাদ
                            জানাই VOYAGE এর জনপ্রিয় শিক্ষক নাহিন ভাইকে আমাকে প্রতিনিয়ত গাইডলাইন দেওয়ার জন্য । VOYAGE এর
                            পরিচালক কামাল স্যারকে ধন্যবাদ প্রতিনিয়ত উৎসাহ দেওয়ার জন্য । সকলকে ধন্যবাদ জানাই আমার পাশে
                            থাকার জন্য
                        </p>
                        <h4>হলি ক্রস কলেজ,তেজগাঁও ঢাকা </h4>

                        
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="quote">“</div>

                        <img src="<?php echo e(asset('public/carousel/std2.jpg')); ?>" alt="Student 2">

                        <h3>তাসনিম তিথি</h3>
                        <h5>১ম ইউনিট-মানবিক (ঢাবি ২০২৪-২৫)</h5>

                        <p>
                            আমি তাসনিম তিথি, ২০২৪-২৫ শিক্ষাবর্ষে ঢাকা বিশ্ববিদ্যালয়ে মানবিক থেকে ‘ক’ ইউনিটে ১ম স্থান
                            অর্জন করেছি । প্রথম ধন্যবাদ জ্ঞাপন করছি মহান আল্লাহ তায়ালার নিকট । আমার এই সাফল্যের পেছনে
                            রয়েছে আমার মা-বাবা এবং শিক্ষকদের অক্লান্ত পরিশ্রম । আমি আমার এই সাফল্যের জন্য বিশেষভাবে
                            কৃতজ্ঞ VOYAGE’র কাছে । VOYAGE’র Orintation Class টি আমাকে ভর্তি পরিক্ষার জন্য সঠিক Guidelines
                            দিয়েছিল যার কারণে আমার এই সাফল্য । আমি Intermediate 1st Year থেকে VOYAGE’র ফার্মগেট শাখায় ভর্তি
                            হয়ে Regular Class, Solve Class, Lecture Sheet সবগুলো অনুসরণ করে আমি আমার সাফল্য অর্জন করেছি
                            । তবে VOYAGE’র Intensive Exam টি আমার সাফল্যে বিশেষ ভূমিকা রেখেছে, আর আমার এই ভর্তি প্রস্তুতিতে
                            আাম সার্বক্ষণিক সাহায্য পেয়েছি VOYAGE’র ইংরেজী শিক্ষক ইমন স্যারের কাছে । তিনি আামকে ইংরেজী
                            বিষয়ের পাশাপাশি ভর্তি প্রস্তুতিতে সকল বিষয়ে Guidelines দিয়েছেন ।
                        </p>
                        <h4>হলি ক্রস কলেজ,তেজগাঁও ঢাকা </h4>

                        
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="quote">“</div>

                        <img src="<?php echo e(asset('public/carousel/std4.jpg')); ?>" alt="Student 3">

                        <h3>আক্তার রূপা</h3>
                        <h5>২য় ইউনিট</h5>

                        <p>
                            আমি আক্তার রূপ, ২০২৪-২৫ শিক্ষাবর্ষে ঢাকা বিশ্ববিদ্যালয়ে গ ইউনিটে (মানবিক) ১ম স্থান অর্জন
                            করেছি – আলহামদুলিল্লাহ আমি মহান আল্লাহর নিকট অশেষ শুকরিয়া জ্ঞাপন করছি । আমার মা-বাব ও
                            শিক্ষকদের প্রতিও খুবই কৃতজ্ঞ । VOYAGE’র Lecture Sheet, Orientation Class, শিক্ষকদের Lecture
                            আমাকে খুবই অনুপ্রাণিত করেছে । সর্বোপরি উত্তরা শাখার পরিচালক শওকত স্যারের তত্ত্বাবধানে আমার এ
                            সাফল্য অর্জিত হয়েছে । পারাবার, তথ্যকোষ, কমপেক্ট বই এবং লেকচার শীট তথ্যে সমৃদ্ধ এবং গোছানো যা
                            ভর্তিযুদ্ধ সহায়ক । আমি VOYAGE’র সাফল্য কামনা করছি ।
                        </p>
                        <h4>হলি ক্রস কলেজ,তেজগাঁও ঢাকা </h4>

                        
                    </div>
                </div>

            </div>
        </div>

        <div class="btn-wrap">
            <a href="" target="_blank">
                <button class="more-btn">আরও দেখুন</button>
            </a>
        </div>
    </section>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

    <script>
        var swiper = new Swiper(".mySlider", {
            slidesPerView: 2,
            spaceBetween: 30,
            loop: true,

            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
                reverseDirection: false // 👈 এখন বাম ➜ ডান যাবে
            },

            speed: 1000,

            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                }
            }
        });
    </script>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\marinevoyagebd\resources\views/frontend/v2/components/home/success_history.blade.php ENDPATH**/ ?>