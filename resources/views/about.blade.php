@vite('resources/css/about.css')

@section('title', 'About Us')

<div class="about-container">

    <section class="hero-section">
        <h1>About Our Company</h1>
        <p>We are dedicated to delivering high-quality products with a seamless shopping experience.</p>
    </section>

    <section class="mission-section">
        <h2>Our Mission</h2>
        <p>
            At Carnelian Ornaments, we design jewelry that celebrates today’s modern elegance — timeless pieces made to shine with meaning. Each creation is thoughtfully crafted to complement your unique style while capturing the beauty of heartfelt moments.

Whether you’re choosing the perfect gift or treating yourself, our collection embodies sophistication, quality, and emotion. From sleek minimal designs to striking statement pieces, every ornament tells a story of love, confidence, and individuality.

Make every occasion unforgettable with Carnelian Ornaments — where modern style meets the art of meaningful gifting.
        </p>
    </section>
<br>
<br>
<!-- start features Area -->
	<section class="features-area section_gap">
    <div class="container">
        <div class="features-row">
            
            <div class="single-feature">
                <div class="f-icon">
                    <img src="{{ asset('images/features/f-icon1.png') }}" alt="">
                </div>
                <h6>Free Delivery</h6>
                <p>Free Shipping on all order</p>
            </div>

            <div class="single-feature">
                <div class="f-icon">
                    <img src="{{ asset('images/features/f-icon2.png') }}" alt="">
                </div>
                <h6>Return Policy</h6>
                <p>Free Shipping on all order</p>
            </div>

            <div class="single-feature">
                <div class="f-icon">
                    <img src="{{ asset('images/features/f-icon3.png') }}" alt="">
                </div>
                <h6>24/7 Support</h6>
                <p>Free Shipping on all order</p>
            </div>

            <div class="single-feature">
                <div class="f-icon">
                    <img src="{{ asset('images/features/f-icon4.png') }}" alt="">
                </div>
                <h6>Secure Payment</h6>
                <p>Free Shipping on all order</p>
            </div>

        </div>
    </div>
</section>

	<!-- end features Area -->
    <section class="team-section">
        <h2>Who We Are</h2>
        <p>
            We are a passionate team of designers, developers, and marketers working together 
            to build a modern e-commerce experience.
        </p>

        <div class="team-grid">
            <div class="team-card">
                <img src="/images/team1.jpg" alt="Team Member">
                <h3>John Doe</h3>
                <p>Founder & CEO</p>
            </div>

            <div class="team-card">
                <img src="/images/team2.jpg" alt="Team Member">
                <h3>Mary Smith</h3>
                <p>Design Lead</p>
            </div>

            <div class="team-card">
                <img src="/images/team3.jpg" alt="Team Member">
                <h3>Michael Lee</h3>
                <p>Marketing Manager</p>
            </div>
        </div>
    </section>

</div>
