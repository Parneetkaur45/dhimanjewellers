<nav class="navbar navbar-expand-lg bg-light fixed-top shadow-lg">
    <div class="container">
        {{-- <a class="navbar-brand" href="index.html">Moso <span class="tooplate-red">Inter</span><span class="tooplate-green">ior</span></a> --}}
        <a class="navbar-brand" href="{{route('homepage')}}">Dhiman <span class="tooplate-red">Jewe</span><span class="tooplate-green">llers</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="{{route('homepage')}}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_2">About</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link click-scroll" href="#section_3" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Shop</a>

                    {{-- <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                        <li><a class="dropdown-item" href="{{route('shop-listing')}}">Shop Listing</a></li>

                        <li><a class="dropdown-item" href="{{route('redirect-page',['name'=> 'all'])}}">Shop Detail</a></li>
                    </ul> --}}
                </li>

                {{-- <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_4">Reviews</a>
                </li> --}}

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_4">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
