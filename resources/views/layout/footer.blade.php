{{-- <footer class="site-footer section-padding">
    <div class="container">
        <div class="row">

            <div class="col-lg-3 col-md-5 col-12 mb-3">
                <h3><a href="{{route('homepage')}}" class="custom-link mb-1">Dhiman Jewellers</a></h3>

                <p class="text-white">Crafted with Passion, Designed for You </p>

            </div>

            <div class="col-lg-3 col-md-3 col-12 ms-lg-auto mb-3">
                <h3 class="text-white mb-3">Shop</h3>

                <p class="text-white mt-2">
                    <i class="bi-geo-alt"></i>
                    Patiala, Punjab
                </p>
            </div>

            <div class="col-lg-3 col-md-4 col-12 mb-3">
                <h3 class="text-white mb-3">Contact Info</h3>

                    <p class="text-white mb-1">
                        <i class="bi-telephone me-1"></i>

                        <a href="tel: 090-080-0760" class="text-white">
                            +91 98776-51367
                        </a>
                    </p>

                    <p class="text-white mb-0">
                        <i class="bi-envelope me-1"></i>

                        <a href="mailto:info@company.com" class="text-white">
                            dhimanjewellers@yahoo.com
                        </a>
                    </p>
            </div>

            <div class="col-lg-6 col-md-7 copyright-text-wrap col-12 d-flex flex-wrap align-items-center mt-4 ms-auto">
                <p class="copyright-text mb-0 me-4">Copyright © dhiman jewellers 2025</p>

                <ul class="social-icon">

                    <li class="social-icon-item">
                        <a href="https://www.facebook.com/share/1DhQQTcyFk/" class="social-icon-link social-icon-facebook bi-facebook"></a>
                    </li>

                    <li class="social-icon-item">
                        <a href="https://www.instagram.com/Dhimanjewellers" class="social-icon-link social-icon-instagram bi-instagram"></a>
                    </li>

                    <li class="social-icon-item">
                        <a href="https://pin.it/1l9WjAgEO" class="social-icon-link social-icon-pinterest bi-pinterest"></a>
                    </li>

                    <li class="social-icon-item">
                        <a href="https://wa.me/9877651367" class="social-icon-link social-icon-whatsapp bi-whatsapp"></a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</footer> --}}
<!-- Footer -->
<footer class="site-footer shimmer-footer py-5">
    <div class="container">
        <div class="row gy-4">

            <!-- Brand Info -->
            <div class="col-lg-3 col-md-6">
                <h3 class="fw-bold mb-3 gold-text">
                    <a href="{{route('homepage')}}" class="text-decoration-none gold-text">
                        Dhiman Jewellers
                    </a>
                </h3>
                <p class="fst-italic text-white-50">✨ Crafted with Passion, Designed for You ✨</p>
                <p class="small text-white-50">Since 1986, helping you shine brighter with timeless jewellery.</p>
            </div>

            <!-- Shop Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3 gold-text">Our Store</h5>
                <p class="mb-0 text-white-50">
                    <i class="bi bi-geo-alt-fill me-2 text-warning"></i> Patiala, Punjab
                </p>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3 gold-text">Contact Us</h5>
                <p class="mb-1 text-white-50">
                    <i class="bi bi-telephone-fill me-2 text-success"></i>
                    <a href="tel:+919877651367" class="text-white text-decoration-none">+91 98776-51367</a>
                </p>
                <p class="mb-0 text-white-50">
                    <i class="bi bi-envelope-fill me-2 text-danger"></i>
                    <a href="mailto:dhimanjewellers@yahoo.com" class="text-white text-decoration-none">
                        dhimanjewellers@yahoo.com
                    </a>
                </p>
            </div>

            <!-- Social Links -->
            <div class="col-lg-3 col-md-6 text-lg-end text-center">
                <h5 class="fw-bold mb-3 gold-text">Follow Us</h5>
                <div class="d-flex justify-content-lg-end justify-content-center gap-2">
                    <a href="https://www.facebook.com/share/1DhQQTcyFk/" class="social-icon-link"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/Dhimanjewellers" class="social-icon-link"><i class="bi bi-instagram"></i></a>
                    <a href="https://pin.it/1l9WjAgEO" class="social-icon-link"><i class="bi bi-pinterest"></i></a>
                    <a href="https://wa.me/9877651367" class="social-icon-link"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

        </div>

        <hr class="border-light my-4">

        <!-- Copyright -->
        <div class="row">
            <div class="col-12 text-center">
                <p class="mb-0 small text-white-50">
                    © 2025 <span class="gold-text">Dhiman Jewellers</span>. All Rights Reserved.
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- CSS -->
<style>
/* Footer Background + Shimmer */
.shimmer-footer {
    position: relative;
    background: #1c1c1c;
    color: #fff;
    overflow: hidden;
}
.shimmer-footer::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        120deg,
        rgba(255, 215, 0, 0.15) 0%,
        rgba(255, 215, 0, 0.05) 40%,
        rgba(255, 215, 0, 0.2) 60%,
        rgba(255, 215, 0, 0.05) 100%
    );
    animation: shimmer 8s linear infinite;
    z-index: 0;
}
@keyframes shimmer {
    0% { transform: translateX(-50%) rotate(25deg); }
    100% { transform: translateX(50%) rotate(25deg); }
}
.shimmer-footer > * {
    position: relative;
    z-index: 1;
}

/* Golden text */
.gold-text {
    color: #ffd700 !important;
    text-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
}

/* Social Icons */
.social-icon-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1px solid #ffd700;
    color: #ffd700;
    transition: all 0.3s ease;
    font-size: 18px;
    text-decoration: none;
}
.social-icon-link:hover {
    background: #ffd700;
    color: #1c1c1c;
    transform: scale(1.1);
    box-shadow: 0 0 12px rgba(255, 215, 0, 0.7);
}
</style>

<!-- Load Bootstrap Icons if not already -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
