<style>
    /* Style for Contact Button */

    /* Modal Styles */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        /* Black background with opacity */
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        width: 600px;
        text-align: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .modal-content h2 {
        margin-top: 0;
    }

    /* Close Button */
    .close {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        cursor: pointer;
    }

    /* Form Styles */
    #contactForm>input,
    textarea {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    #contactFormTwo>input,
    textarea {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    #contactButton {
        position: fixed;
        right: 15px;
        bottom: 50px;
        height: 60px;
        width: 60px;
        z-index: 999 !important;
    }

    @media (max-width: 767px) {}

</style>

@if(Auth::check())
@else
<div>
    <a href="https://wa.me/+8801924534532" target="_blank" id="contactButton">
        <i class="fab fa-whatsapp fa-3x" style="color: #25D366;"></i>
    </a>
</div>

<!-- Popup Modal -->
<div id="contactModal" class="modal">
    <div class="modal-content text-right">
        <span class="close">&times;</span>
        <div class="logo">
            <img src="{{ asset('frontend/img/logo.png') }}" alt="" style="height: 150ps; width: 150px;">
        </div>
        <h2>Contact Us</h2>
        <form id="contactForm" action="{{ route('frontend.v2.contact-message') }}" method="post">
            @csrf
            <input type="text" id="first_name" name="first_name" placeholder="Enter Your Full Name" required>
            <input type="number" id="phone" name="phone" placeholder="Give us your contact no so we can reach you out." required>
            {{-- <input type="email" id="email" name="email" placeholder="Email: (Reply will go to this email)" required > --}}
            <input type="email" id="email" name="email" placeholder="Email: (Reply will go to this email)" required />
            <input type="text" id="topic" name="topic" placeholder="Topic" required>
            <textarea id="message" name="message" rows="4" placeholder="Enter Your Message" required></textarea>
            <button type="submit" class="btn btn-primary">Submit</button>
            <p id="error-message" style="color: red; display: none;">Please enter an email with @gmail.com,  @yahoo.com, @hotmail.com, or @outlook.com.</p>

        </form>
    </div>
</div>
@endif



<footer class="pt-lg-10 footer bg-white">
    <div class="container mobilfooter">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-12">
                <!-- about company -->
                <div class="mb-4 mt-2">
                    <img src="{{ asset('frontend/images/voyage_logo.png') }}" alt="" style="width:150px;" class="img-fluid">
                    <div class="mt-4">
                        {{--<p style=" width: 100% !important; text-align: justify !important;">{!! get_setting('footer_about') !!}</p>--}}
                        <p style=" width: 100% !important; text-align: justify !important;">বিশ্বমানের নাগরিকত্ব (Royal Citizenship), আন্তর্জাতিক মানের বেতন কাঠামো, বিশ্বের বিভিন্ন দেশের বিভিন্ন ভাষার মানুষের সাথে একত্রে কাজ করার সুযোগ, বিশ্বব্যাপী উচ্চ শিক্ষা গ্রহণের সহজ সুযোগ এই পেশাকে বিশ্বমানের পেশায় রূপ দিয়েছে।</p>
                        <!-- social media -->
                        
                    </div>
                </div>
            </div>
            <div class="offset-lg-1 col-lg-2 col-md-3 col-6">
                <div class="mb-4">
                    <!-- list -->
                    <h3 class="fw-bold mb-3">About Us</h3>
                    <ul class="list-unstyled nav nav-footer flex-column nav-x-0">
                        <li><a href="{{ url('faculty') }}" class="nav-link">Faculty</a></li>
                        <li><a href="{{ url('course-list') }}" class="nav-link">Courses</a></li>
                        <li><a href="{{ url('frontend/gallery') }}" class="nav-link">Gallery</a></li>
                        
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <div class="mb-4">
                    <!-- list -->
                    <h3 class="fw-bold mb-3">Others Link</h3>
                    <ul class="list-unstyled nav nav-footer flex-column nav-x-0">
                        <li><a href="{{ url('faq') }}" class="nav-link">FAQ</a></li>
                        <li><a href="{{ route('frontend.v2.rules') }}" class="nav-link">Terms & Conditions</a></li>
                        {{--<li><a href="#" class="nav-link">Disclaimer</a></li>
                        <li><a href="#" class="nav-link">Notice Board</a></li>
                        <li><a href="#" class="nav-link">Join as a Teacher</a></li>
                        <li><a href="{{ route('frontend.v2.carrier') }}" class="nav-link">Career</a></li>
                        <li><a href="{{ route('frontend.v2.drop-cv') }}" class="nav-link">Drop CV</a></li>--}}
                    </ul>

                </div>
            </div>
            <div class="col-lg-3 col-md-12">
                <!-- contact info -->
                <div class="mb-4">
                    <h3 class="fw-bold mb-3">Contact Us</h3>
                     <ul class="list-unstyled nav nav-footer flex-column nav-x-0">
                        <li><a href="tel:+8801777881355" class="nav-link"> +8801777881355 </a></li>
                        <li><a href="tel:+8801531961922" class="nav-link"> +88015319619225 </a></li>
                    </ul>
                    <p>
                        অফিস : ১০৪, ক্যাপিটাল সুপার মার্কেট, গ্রীন রোড (আনন্দ সিনেমা হলের বিপরীতে), ফার্মগেট ঢাকা-১২০৫।
                    </p>
                   
                    
                    <div class="fs-4 mt-4">
                            <a href="https://www.facebook.com/VoyageMarineAdmissionCare" class="mdi mdi-facebook text-muted me-2" style="font-size: 30px;"></a>
                            <a href="https://www.youtube.com/@voyagemarinebd" class="mdi mdi-youtube text-muted me-2" style="font-size: 30px;"></a>
                            <a href="https://www.instagram.com/voyagemarinebd" class="mdi mdi-instagram text-muted me-2" style="font-size: 30px;"></a>
                            <a href="tel:+8801777881355" class="mdi mdi-phone text-muted me-2" style="font-size: 30px;"></a>
                            <a href="mailto:voyagemarineacc@gmail.com" class="mdi mdi-email text-muted me-2" style="font-size: 30px;"></a>
                        </div>

                </div>
            </div>
        </div>
        <div class="row align-items-center g-0 border-top">
            <!-- Desc -->
            <div class="col-lg-12 col-md-12 col-12 col-sm-6 mt-3 mb-5">
    <p class="m-0">
        Copyright &copy; {{ date('Y') }} Marine Voyage. 
        All Rights Reserved. Developed by 
        <a target="_blank" href="https://www.banglasoftcomputer.com">Banglasoft Computer</a>
    </p>
</div>


            <!-- Links -->
            {{-- <div class="col-12 col-md-7 col-lg-8 d-md-flex justify-content-end">--}}
            {{-- <nav class="nav nav-footer">--}}
            {{-- <a class="nav-link ps-0" href="#">Privacy Policy</a>--}}
            {{-- <a class="nav-link px-2 px-md-3" href="#">Cookie Notice  </a>--}}
            {{-- <a class="nav-link" href="#">Terms of Use</a>--}}
            {{-- </nav>--}}
            {{-- </div>--}}
        </div>
    </div>
</footer>


{{-- 


<script>

    
    document.getElementById("contactForm").addEventListener("submit", function(event) {
        const emailInput = document.getElementById("email").value;
        const validDomains = /@(gmail\.com|yahoo\.com|hotmail\.com|outlook\.com)$/;
        const errorMessage = document.getElementById("error-message");

        // Check if the email matches the allowed domains
        if (!validDomains.test(emailInput)) {
            event.preventDefault(); // Prevent form submission
            errorMessage.style.display = "block"; // Show error message
        } else {
            errorMessage.style.display = "none"; // Hide error message
        }
    });


    // Get elements
    const contactButton = document.getElementById('contactButton');
    const modal = document.getElementById('contactModal');
    const closeButton = document.querySelector('.close');

    // Open modal when clicking the contact button
    contactButton.addEventListener('click', () => {
        modal.style.display = 'flex';
    });

    // // Close modal when clicking the close button
    closeButton.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    // // Close modal if clicking outside the modal content
    // window.addEventListener('click', (event) => {
    if (event.target === modal) {
        modal.style.display = 'none';
    }

</script> --}}



<script>
   

</script>