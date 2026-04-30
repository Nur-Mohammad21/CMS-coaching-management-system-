

<?php $__env->startSection('content'); ?>
<div class="container-fluid my-5">
    <div class="row">
        <!-- Header Section -->
        <div class="col-12">
            <div class="card bg-primary text-white shadow text-center mb-4">
                <div class="card-body">
                    <h1 class="display-5 mb-0" style="color: white !important;">About Us</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="row align-items-center">
        <!-- Left Column: Text Content -->
        <div class="col-md-6">
            <div class="p-3">
                <h3 class="text-primary fw-bold mb-3">মেরিন ভর্তির জন্য কেন ভয়েজ?</h3>
                <p class="mb-3 text-justify">
                    মেরিন ইঞ্জিনিয়ারিং নিয়ে দীর্ঘ ১৮ বছর যাবৎ কোচিং করিয়ে শত শত ছেলে-মেয়েকে এই পেশায় জায়গা করে দিয়ে সুনামের সহিত কার্যক্রম পরিচালনাকারী একমাত্র প্রতিষ্ঠান <strong>ভয়েজ</strong>।
                    মেরিন ইঞ্জিনিয়ারিং কোচিং করে ভয়েজ থেকে অনেক ছেলে-মেয়ে মেরিনের পাশাপাশি বিভিন্ন বিশ্ববিদ্যালয়ে নিজেদের অবস্থান তৈরি করছে প্রতি বছর।
                </p>

                <h4 class="text-dark fw-semibold mt-4">মেরিনের একাডেমিক শিক্ষা :</h4>
                <ul class="mb-3">
                    <li>রাজনৈতিক কোলাহলমুক্ত, ধুমপানমুক্ত পরিবেশ।</li>
                    <li>দেশি ও বিদেশী প্রশিক্ষকের সান্নিধ্য।</li>
                    <li>বাংলা ও ইংরেজি ভাষায় সমান দক্ষতা অর্জনের সুযোগ।</li>
                    <li>তাৎক্ষণিক সিদ্ধান্ত গ্রহণ ও নেতৃত্বের বিকাশ।</li>
                    <li>শারীরিক ও মানসিক বিকাশ নিশ্চিতকরণ।</li>
                </ul>
                <p>
                    <strong>একজন ক্যাপ্টেন বা চীফ ইঞ্জিনিয়ারের মাসিক বেতন:</strong> সর্বনিম্ন ১০-১২ হাজার ডলার (১০-১২ লক্ষ টাকা)।<br>
                    <strong>প্রোমোশনের সুযোগ:</strong> ক্যারিয়ার শুরুর ৮-১০ বছরে চীফ ইঞ্জিনিয়ার বা ক্যাপ্টেন হওয়া সম্ভব।
                </p>

                <h4 class="text-dark fw-semibold mt-4">মেরিটাইম শিক্ষা :</h4>
                <p class="mb-3">
                    ২ বছর একাডেমিক প্রশিক্ষণ, ১ বছর সমুদ্রগামী জাহাজে অন দা জব প্রশিক্ষণ (বেতনসহ), ও ৪র্থ বছর একাডেমিক অধ্যয়ন শেষে একজন ক্যাডেট অর্জন করে:
                </p>
                <ul>
                    <li>প্রি-সি নটিক্যাল সায়েন্স বা প্রি-সি মেরিন ইঞ্জিনিয়ারিং সনদ</li>
                    <li>ব্যাচেলর অব মেরিটাইম সায়েন্স (অনার্স) ডিগ্রী</li>
                </ul>
                <p>
                    <strong>দুইটি বিভাগ রয়েছে:</strong><br>
                    ⦿ ডেক অফিসার (নটিক্যাল)<br>
                    ⦿ মেরিন ইঞ্জিনিয়ারিং (নৌ প্রকৌশলী)
                </p>
            </div>
        </div>

        <!-- Right Column: Image -->
        <div class="col-md-6 text-center">
            <img src="<?php echo e(asset('frontend/images/about-us.jpg')); ?>" 
                 class="img-fluid rounded shadow" 
                 alt="About Us Image" style="max-height: 450px;">
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.v2.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/about/about.blade.php ENDPATH**/ ?>