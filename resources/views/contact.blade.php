@vite(['resources/css/contact.css'])


<section class="contact-section">
    <div class="container">

        <div class="contact-wrapper">

            <!-- LEFT SIDE -->
            <div class="contact-info-box">

                <h2 class="contact-title">Get In Touch</h2>
                <p class="contact-sub">We’d love to hear from you!</p>

                <div class="info-block">
                    <i class="ri-map-pin-line"></i>
                    <div>
                        <h4>Tambaram, Chennai</h4>
                        <p>Angeline Anderson, D2 , VGK Saindhavi,Plot No:7,8, 9 & 10, Bank Colony 1st St, Kumarasamy Nagar,Madambakkam, Chennai, Tamil Nadu 600126</p>
                    </div>
                </div>

                <div class="info-block">
                    <i class="ri-phone-line"></i>
                    <div>
                        <h4>+91 93605 78453</h4>
                        <p>Mon–Fri (9AM–6PM)</p>
                    </div>
                </div>

                <div class="info-block">
                    <i class="ri-mail-line"></i>
                    <div>
                        <h4>support@colorlib.com</h4>
                        <p>We reply within 24 hours</p>
                    </div>
                </div>

                <div class="social-icons">
                    <a href="#"><i class="ri-facebook-fill"></i></a>
                    <a href="#"><i class="ri-instagram-line"></i></a>
                    <a href="#"><i class="ri-linkedin-fill"></i></a>
                    <a href="#"><i class="ri-twitter-x-line"></i></a>
                    <a href="#"><i class="ri-youtube-fill"></i></a>
                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="contact-form-box">
                <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
                    @csrf   
                    <div class="input-group">
                        <i class="ri-user-3-line"></i>
                        <input type="text" name="name" placeholder="Your Name">
                    </div>

                    <div class="input-group">
                        <i class="ri-mail-open-line"></i>
                        <input type="email" name="email" placeholder="Email Address">
                    </div>

                    <div class="input-group">
                        <i class="ri-pencil-line"></i>
                        <input type="text" name="subject" placeholder="Subject">
                    </div>

                    <div class="input-group textarea-group">
                        <i class="ri-chat-3-line"></i>
                        <textarea name="message" placeholder="Message"></textarea>
                    </div>

                    <button type="submit" class="primary-btn">Send Message</button>

                </form>
            </div>

        </div>

    </div>
    @if(session('success'))
    <div class="alert-box">
        {{ session('success') }}
    </div>
@endif

</section>

<!-- Remixicon CDN -->
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
