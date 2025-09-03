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
        <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100;300;400;600;700&display=swap" rel="stylesheet">

        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">
        <link href="{{ asset('css/owl.carousel.min.css') }}" rel="stylesheet">
        <link href="{{ asset('css/tooplate-moso-interior.css') }}" rel="stylesheet">
    </head>

    <body class="shop-detail-page">

@include('layout.header')
        <main>
            <header class="site-header d-flex justify-content-center align-items-center">

                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-12">
                            <h1 class="text-white">Collection of {{$product}}</h1>
                            <h5 class="text-white">Design your dream piece today. Our expert artisans will bring your vision to life with every custom detail, from handpicked stones to personalized engravings</h5>
                        </div>
                    </div>
                </div>
            </header>

            <section class="shop-detail-gallery section-padding">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-12">
                            <h4 class="text-center mb-4">Your imagination, our craftsmanship. Create a piece that’s as unique as you are — let us help you design something extraordinary.</h4>
                        </div>
                        @if($product == 'Rings')
                        <!-- Image Gallery -->
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                            {{-- <img src="../images/ring1.jpg" class="about-image about-image-small img-fluid" alt=""> --}}
                            <img src="../images/ring1.jpg" class="shop-image img-fluid" alt="">

                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="../images/ring2.jpg" class="shop-image img-fluid" alt="Product 2">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="../images/ring3.jpeg" class="shop-image img-fluid" alt="Product 3">
                                </div>
                            </div>
                        </div>

                        <!-- Add more images as needed -->
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/mock-up-poster-modern-dining-room-interior-design-with-white-empty-wall.jpg" class="shop-image img-fluid" alt="Product 4">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/minimal-bathroom-interior-design-with-wooden-furniture.jpg" class="shop-image img-fluid" alt="Product 5">
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($product == 'Earings')
                        <!-- Image Gallery -->
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                            <img src="../images/jewellery3.jpg" class="shop-image img-fluid" alt="">

                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="../images/jewellery3.jpg" class="shop-image img-fluid" alt="Product 2">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="../images/jewellery3.jpg" class="shop-image img-fluid" alt="Product 3">
                                </div>
                            </div>
                        </div>

                        <!-- Add more images as needed -->
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/mock-up-poster-modern-dining-room-interior-design-with-white-empty-wall.jpg" class="shop-image img-fluid" alt="Product 4">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/minimal-bathroom-interior-design-with-wooden-furniture.jpg" class="shop-image img-fluid" alt="Product 5">
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($product == 'Pandents')
                        <!-- Image Gallery -->
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                            <img src="../images/pandent.jpeg" class="shop-image img-fluid" alt="">

                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="../images/img8.jpeg" class="shop-image img-fluid" alt="Product 2">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/childrens-bed-nursery-cot-velvet-childrens-room.jpg" class="shop-image img-fluid" alt="Product 3">
                                </div>
                            </div>
                        </div>

                        <!-- Add more images as needed -->
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/mock-up-poster-modern-dining-room-interior-design-with-white-empty-wall.jpg" class="shop-image img-fluid" alt="Product 4">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/minimal-bathroom-interior-design-with-wooden-furniture.jpg" class="shop-image img-fluid" alt="Product 5">
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($product == 'Pandent Sets')
                        <!-- Image Gallery -->
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                            <img src="../images/img5.jpg" class="shop-image img-fluid" alt="">

                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="../images/img8.jpeg" class="shop-image img-fluid" alt="Product 2">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/childrens-bed-nursery-cot-velvet-childrens-room.jpg" class="shop-image img-fluid" alt="Product 3">
                                </div>
                            </div>
                        </div>

                        <!-- Add more images as needed -->
                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/mock-up-poster-modern-dining-room-interior-design-with-white-empty-wall.jpg" class="shop-image img-fluid" alt="Product 4">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="shop-thumb">
                                <div class="shop-image-wrap">
                                    <img src="images/shop/minimal-bathroom-interior-design-with-wooden-furniture.jpg" class="shop-image img-fluid" alt="Product 5">
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </section>

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#36363e" fill-opacity="1" d="M0,96L40,117.3C80,139,160,181,240,186.7C320,192,400,160,480,149.3C560,139,640,149,720,176C800,203,880,245,960,250.7C1040,256,1120,224,1200,229.3C1280,235,1360,277,1400,298.7L1440,320L1440,320L1400,320C1360,320,1280,320,1200,320C1120,320,1040,320,960,320C880,320,800,320,720,320C640,320,560,320,480,320C400,320,320,320,240,320C160,320,80,320,40,320L0,320Z"></path></svg>

        </main>

        @include('layout.footer')
        <!-- JAVASCRIPT FILES -->
        <script src="{{ asset('js/jquery.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('js/click-scroll.js') }}"></script>
        <script src="{{ asset('js/jquery.backstretch.min.js') }}"></script>
        <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('js/custom..js') }}"></script>

    </body>
</html>
