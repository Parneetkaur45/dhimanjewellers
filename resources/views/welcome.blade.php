<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="Tooplate">

    <title>Dhiman Jewellers</title>

    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100;300;400;600;700&display=swap"
        rel="stylesheet">

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">

    <link href="{{ asset('css/owl.carousel.min.css') }}" rel="stylesheet">

    <link href="{{ asset('css/tooplate-moso-interior.css') }}" rel="stylesheet">
</head>
<style>
    .hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
    }

    .gold-text {
        color: #ffd700 !important;
        text-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
    }

    /* Shop Card */
    .shop-thumb {
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .shop-thumb:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    /* Image Wrap */
    .shop-image-wrap {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
    }

    .shop-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .shop-thumb:hover .shop-image {
        transform: scale(1.1);
    }

    /* Overlay Button */
    .shop-btn-wrap {
        position: absolute;
        bottom: 15px;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .shop-thumb:hover .shop-btn-wrap {
        opacity: 1;
        transform: translateX(-50%) translateY(-5px);
    }

    /* Golden Button */
    .btn-gold {
        background: #ffd700;
        color: #1c1c1c;
        font-weight: bold;
        border-radius: 25px;
        padding: 8px 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(255, 215, 0, 0.4);
    }

    .btn-gold:hover {
        background: #e6c200;
        color: #fff;
        box-shadow: 0 6px 16px rgba(255, 215, 0, 0.6);
    }

    /* Gold Theme */
    .gold-text {
        color: #d4af37 !important;
        text-shadow: 0px 0px 8px rgba(212, 175, 55, 0.4);
    }

    /* Buttons */
    .btn-gold {
        background: #d4af37;
        color: #1c1c1c;
        font-weight: 600;
        border-radius: 30px;
        padding: 10px 22px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4);
    }

    .btn-gold:hover {
        background: #b8962d;
        color: #fff;
        box-shadow: 0 6px 18px rgba(212, 175, 55, 0.6);
    }

    /* About Images */
    .about-image {
        border-radius: 15px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .about-image:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    /* Opening Hours Block */
    .featured-custom-block {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        transition: transform 0.3s ease;
    }

    .featured-custom-block:hover {
        transform: translateY(-5px);
    }

    /* Luxury background (black + gold gradient) */
    .opening-hours-section {
        background: linear-gradient(135deg, #1a1a1a 40%, #2a2a2a 100%);
        position: relative;
    }

    /* Elegant golden text */
    .gold-text {
        color: #d4af37 !important;
        text-shadow: 0px 0px 8px rgba(212, 175, 55, 0.4);
    }

    /* Card style */
    .opening-card {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid #d4af37;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .opening-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(212, 175, 55, 0.3);
    }
    /* Bounce animation for arrow */
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-15px); }
        60% { transform: translateY(-7px); }
    }

    /* Highlighted gold text */
    .hero-title span {
        text-shadow: 0 0 10px #FFD700, 0 0 20px #FFD700;
    }

    /* Smooth fade-in text */
    .hero-section-text {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 1.2s forwards;
    }
    .hero-section-text h1 {
        animation-delay: 0.5s;
    }
    .hero-section-text p {
        animation-delay: 1s;
    }

    @keyframes fadeInUp {
        to { opacity:1; transform: translateY(0); }
    }
</style>

<body>
    @include('layout.header')

    <main>
      <section class="hero-section hero-slide d-flex justify-content-center align-items-center" id="section_1"
         style="position: relative; min-height: 100vh; background: url('your-background-image.jpg') center/cover no-repeat;">

    <!-- Optional overlay for better text readability -->
    <div style="position:absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); z-index:1;"></div>

    <div class="container position-relative text-center" style="z-index: 2;">
        <div class="row">
            <div class="col-lg-8 col-12 mx-auto">
                <div class="hero-section-text">
                    <small class="section-small-title text-light fw-bold" style="letter-spacing:2px;">
                        Welcome to Dhiman Jewellers <i class="hero-icon bi-house"></i>
                    </small>

                    <h1 class="hero-title text-white mt-3 mb-4" style="font-size: 3rem; line-height:1.2; font-weight:bold;">
                        Discover <span style="color:#FFD700;">Timeless Elegance</span> <br> with Our Exquisite Jewelry Collections
                    </h1>

                    <p class="text-light fs-5 mb-4" style="opacity:0.9;">
                        Handcrafted luxury with every detail, jewelry that tells your story.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll arrow positioned at the bottom center -->
    <a class="bi-arrow-down hero-btn-link smoothscroll text-light" href="#section_2"
       style="position:absolute; bottom:20px; left:50%; transform: translateX(-50%); font-size: 2rem; animation: bounce 2s infinite; z-index:2;"></a>

</section>

        <section class="about-section section-padding bg-light" id="section_2">
            <div class="container">
                <div class="row align-items-center g-4">

                    <!-- Text Section -->
                    <div class="col-lg-5 col-12">
                        <small class="section-small-title gold-text">Our Story</small>

                        <h2 class="mt-3 mb-4 fw-bold">
                            <span class="text-muted">Introducing</span>
                            <span class="gold-text">Dhiman Jewellers</span>
                        </h2>

                        <h4 class="text-secondary mb-3 fst-italic">
                            Handcrafted with Passion, Designed to Perfection
                        </h4>

                        <p class="text-muted">
                            At <span class="fw-bold gold-text">Dhiman Jewellers</span>, we believe jewelry is more than
                            an accessory —
                            it’s a timeless story of love, heritage, and elegance. With decades of craftsmanship,
                            our skilled artisans create exquisite pieces that reflect both tradition and modern
                            artistry.
                        </p>

                        <p class="text-muted">
                            From <strong>timeless engagement rings</strong> to <strong>bespoke necklaces</strong>,
                            every jewel is designed to celebrate life’s precious moments and
                            express your individuality with grace.
                        </p>

                        <a href="#section_3" class="btn btn-gold mt-3">Explore Our Collection</a>
                    </div>

                    <!-- Image 1 -->
                    <div class="col-lg-3 col-md-5 col-5 mx-lg-auto">
                        <img src="images/img2.jpg" class="about-image img-fluid rounded shadow" alt="Crafting Jewelry">
                    </div>

                    <!-- Image 2 -->
                    <div class="col-lg-4 col-md-7 col-7">
                        <img src="images/img5.jpg" class="about-image img-fluid rounded shadow" alt="Elegant Jewelry">
                    </div>
                </div>
            </div>
        </section>
        <!-- Opening Hours -->
        <section class="opening-hours-section text-white py-5">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-6 col-12">
                        <div class="opening-card p-5 rounded shadow-lg">
                            <h2 class="mb-4 fw-bold gold-text">Opening Hours</h2>
                            <div class="d-flex justify-content-center align-items-start">
                                <i class="bi-clock me-3 fs-2 gold-text"></i>
                                <div>
                                    <p class="mb-2">
                                        Mon - Sat ~
                                        <strong>10:00 AM - 8:00 PM</strong>
                                    </p>
                                    <p class="mb-0">Sunday ~ <span class="fw-bold text-danger">Closed</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="shop-section section-padding" id="section_3">
            <div class="container">
                <div class="row text-center mb-5">
                    <div class="col-lg-12">
                        <small class="section-small-title gold-text">@Dhiman Jewellers</small>
                        <h4 class="mt-2 mb-3 fw-bold fst-italic text-muted">“Where Every Piece Tells a Story”</h4>
                        <h2 class="fw-bold display-6">
                            <span class="gold-text">Explore</span> Our Exquisite Collection of Fine Jewelry
                        </h2>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Rings -->
                    <div class="col-lg-6 col-md-6">
                        <div class="shop-thumb shadow-sm">
                            <div class="shop-image-wrap">
                                <a href="{{ route('redirect-page', ['name' => 'rings']) }}">
                                    <img src="images/rings.jpg" class="shop-image img-fluid" alt="Rings">
                                </a>
                                {{-- <div class="shop-btn-wrap">
                                    <a href="{{ route('redirect-page', ['name' => 'rings']) }}"
                                        class="shop-btn btn btn-gold">
                                        Explore More
                                    </a>
                                </div> --}}
                            </div>
                            <div class="shop-body text-center mt-3">
                                <h4 class="fw-bold">Rings</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Earrings -->
                    <div class="col-lg-6 col-md-6">
                        <div class="shop-thumb shadow-sm">
                            <div class="shop-image-wrap">
                                <a href="{{ route('redirect-page', ['name' => 'earings']) }}">
                                    <img src="images/ear.jpg" class="shop-image img-fluid" alt="Earrings">
                                </a>
                                {{-- <div class="shop-btn-wrap">
                                    <a href="{{ route('redirect-page', ['name' => 'earings']) }}"
                                        class="shop-btn btn btn-gold">
                                        Explore More
                                    </a>
                                </div> --}}
                            </div>
                            <div class="shop-body text-center mt-3">
                                <h4 class="fw-bold">Earrings</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Pendant -->
                    <div class="col-lg-4 col-md-6">
                        <div class="shop-thumb shadow-sm">
                            <div class="shop-image-wrap">
                                <a href="{{ route('redirect-page', ['name' => 'pandents']) }}">
                                    <img src="images/img8.jpeg" class="shop-image img-fluid" alt="Pendant">
                                </a>
                                {{-- <div class="shop-btn-wrap">
                                    <a href="{{ route('redirect-page', ['name' => 'pandents']) }}"
                                        class="shop-btn btn btn-gold">
                                        Explore More
                                    </a>
                                </div> --}}
                            </div>
                            <div class="shop-body text-center mt-3">
                                <h4 class="fw-bold">Customize Pendant</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Pendant Set -->
                    <div class="col-lg-4 col-md-6">
                        <div class="shop-thumb shadow-sm">
                            <div class="shop-image-wrap">
                                <a href="{{ route('redirect-page', ['name' => 'pandent-set']) }}">
                                    <img src="images/pandent-set.jpeg" class="shop-image img-fluid"
                                        alt="Pendant Set">
                                </a>
                                {{-- <div class="shop-btn-wrap">
                                    <a href="{{ route('redirect-page', ['name' => 'pandent-set']) }}"
                                        class="shop-btn btn btn-gold">
                                        Explore More
                                    </a>
                                </div> --}}
                            </div>
                            <div class="shop-body text-center mt-3">
                                <h4 class="fw-bold">Pendant Sets</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Bracelets -->
                    <div class="col-lg-4 col-md-6">
                        <div class="shop-thumb shadow-sm">
                            <div class="shop-image-wrap">
                                <a href="{{ route('redirect-page', ['name' => 'bracelet']) }}">
                                    <img src="images/brecellet.jpeg" class="shop-image img-fluid" alt="Bracelets">
                                </a>
                                {{-- <div class="shop-btn-wrap">
                                    <a href="{{ route('redirect-page', ['name' => 'bracelet']) }}"
                                        class="shop-btn btn btn-gold">
                                        Explore More
                                    </a>
                                </div> --}}
                            </div>
                            <div class="shop-body text-center mt-3">
                                <h4 class="fw-bold">Bracelets</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-section py-5" id="section_4"
            style="background: linear-gradient(135deg, #ffd74f, #ffcc33);">
            <div class="container">
                <!-- Heading -->
                <div class="row text-center mb-5">
                    <div class="col-lg-12">
                        <small class="section-small-title text-dark fw-semibold" style="letter-spacing: 3px;">
                            We’d Love to Hear From You!
                        </small>
                        <h2 class="fw-bold text-dark mt-3 mb-3" style="font-size: 2.8rem;">
                            ✨ Connect with <span class="text-white bg-dark px-3 py-1 rounded shadow">Dhiman
                                Jewellers</span> ✨
                        </h2>
                        <p class="text-dark mt-3 fs-5">
                            <em>“Your satisfaction is our most precious gem.”</em>
                            From custom designs to timeless classics, we’re here to craft jewelry that
                            reflects <strong>your elegance and story</strong>.
                        </p>
                    </div>
                </div>

                <!-- Info Boxes -->
                <div class="row justify-content-center text-center">
                    <!-- Address -->
                    <div class="col-md-4 mb-4">
                        <div class="p-4 shadow rounded bg-white h-100 hover-card">
                            <i class="bi bi-geo-alt-fill fs-1 text-warning mb-3"></i>
                            <h5 class="fw-bold text-dark">Our Store</h5>
                            <p class="mb-0 text-muted">Patiala, Punjab</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-4 mb-4">
                        <div class="p-4 shadow rounded bg-white h-100 hover-card">
                            <i class="bi bi-telephone-fill fs-1 text-success mb-3"></i>
                            <h5 class="fw-bold text-dark">Call Us</h5>
                            <a href="tel:+919877651367" class="d-block text-dark fw-semibold fs-5">+91 98776-51367</a>
                            <p class="text-muted small mt-2">We’re just a call away</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-4 mb-4">
                        <div class="p-4 shadow rounded bg-white h-100 hover-card">
                            <i class="bi bi-envelope-fill fs-1 text-danger mb-3"></i>
                            <h5 class="fw-bold text-dark">Email Us</h5>
                            <a href="mailto:dhimanjewellers@yahoo.com" class="d-block text-dark fw-semibold fs-6">
                                dhimanjewellers@yahoo.com
                            </a>
                            <p class="text-muted small mt-2">Write to us anytime</p>
                        </div>
                    </div>
                </div>

                <!-- Closing Line -->
                <div class="row mt-5">
                    <div class="col-lg-8 mx-auto text-center">
                        <h5 class="fst-italic fw-bold text-wrap px-3"
                            style="font-size: 1.5rem; line-height: 1.8;
                        background: linear-gradient(90deg, #b8860b);
                        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
                        display: inline-block; max-width: 100%;">
                            🌟 “Every jewel is a spark of love and elegance — let us craft yours.” 🌟
                        </h5>

                    </div>
                </div>
            </div>
        </section>


        {{-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#36363e" fill-opacity="1" d="M0,96L40,117.3C80,139,160,181,240,186.7C320,192,400,160,480,149.3C560,139,640,149,720,176C800,203,880,245,960,250.7C1040,256,1120,224,1200,229.3C1280,235,1360,277,1400,298.7L1440,320L1440,320L1400,320C1360,320,1280,320,1200,320C1120,320,1040,320,960,320C880,320,800,320,720,320C640,320,560,320,480,320C400,320,320,320,240,320C160,320,80,320,40,320L0,320Z"></path></svg> --}}

        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#1c1c1c" fill-opacity="1"
                d="M0,96L40,117.3C80,139,160,181,240,186.7C320,192,400,160,480,149.3C560,139,640,149,720,176C800,203,880,245,960,250.7C1040,256,1120,224,1200,229.3C1280,235,1360,277,1400,298.7L1440,320L0,320Z">
            </path>
        </svg>
    </main>

    @include('layout.footer')

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/click-scroll.js') }}"></script>
    <script src="{{ asset('js/jquery.backstretch.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>

</body>

</html>
