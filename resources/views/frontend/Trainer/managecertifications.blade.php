<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/frontend/css/googleapis2.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/logo.png') }}">
    <title>Manage Certification | ACADEMIX</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendors/frontend/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/templatemo-scholar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper-bundle.min2.css') }}" />
</head>

<body>

    <!-- ** Preloader Start ** -->
    <div id="js-preloader" class="js-preloader">
        <div class="preloader-inner">
            <span class="dot"></span>
            <div class="dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <!-- ** Preloader End ** -->

    <!-- ** Header Area Start ** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ** Logo Start ** -->
                        <a href="/Trainer" class="logo">
                            <h1>ACADEMIX</h1>
                            <!--<img src="assets/images/logo.png" alt="logo academix" class="icon-logo">-->
                        </a>
                        <!-- ** Logo End ** -->

                        <!-- ** Menu Start ** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="{{ route('Trainer', ['id' => $format->id]) }}">Home</a></li>
                            <li class="scroll-to-section"><a href="{{ route('manageformations', ['id' => $format->id]) }}">Manage Formations</a></li>
                            <li class="scroll-to-section"><a href="{{ route('managecertifications', ['id' => $format->id]) }}" class="active">Participants List</a></li>
                            <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log Out</a></li>
                        </ul>
                        <!-- ** Menu End ** -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ** Header Area End ** -->

    <div class="main-banner" id="top">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="owl-carousel owl-banner">
              <div class="item item-4">
                <div class="header-text">
                  <h2>Trainer Hub: Explore List of Participants</h2>
                  <p>Explore All the Participants that Take the certificat in your Formations.</p>
                </div>
              </div> 
            </div>
          </div>
        </div>
      </div>
  </div>

    <section>
        <div class="section events" id="events">
            <div class="container">
                <div class="row">
                    @foreach ($participants as $data)
                        <div class="col-lg-12 col-md-6">
                            <div class="item">
                                <div class="row">
                                    <div class="col-lg-9">
                                        <ul>
                                            <li>
                                                <span class="category">{{ $format->specialité }}</span>
                                                <h4>{{ $data['participant']->nom }} {{ $data['participant']->prenom }}</h4>
                                            </li>
                                            <li>
                                                <span>Formation: </span>
                                                <h4>{{ $data['formation']->title }}</h4>
                                            </li>
                                            <li>
                                                <span>Date:</span>
                                                <h6>{{ $data['certification']->created_at->format('d M Y') }}</h6>
                                            </li>
                                            <li>
                                                <span>Trainer:</span>
                                                <h6>{{ $format->nom }} {{ $format->prenom }}</h6>
                                            </li>
                                        </ul>
                                        <a href="#"><i class="fa fa-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="col-lg-12">
                <p>Copyright © 2024 Academix. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- Bootstrap core JavaScript -->
    <script src="{{ asset('vendors/frontend/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendors/frontend/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/isotope.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/counter.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/custom.js') }}"></script>

</body>

</html>
