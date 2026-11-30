<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/frontend/css/googleapis.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/logo.png') }}">
    <title>Participant | Quiz</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendors/frontend/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/templatemo-scholar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper-bundle.min.css') }}">
</head>

<body>

    <!-- Preloader Start -->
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
    <!-- Preloader End -->

    <!-- Header Area Start -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- Logo Start -->
                        <a href="/participant" class="logo">
                            <h1>ACADEMIX</h1>
                        </a>
                        <!-- Logo End -->

                        <!-- Menu Start -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="{{ route('Participant', ['id' => $participant->id]) }}">Home</a></li>
                            <li class="scroll-to-section"><a href="{{ route('allformations', ['id' => $participant->id]) }}">Formations</a></li>
                            <li class="scroll-to-section"><a href="{{ route('myformations', ['id' => $participant->id]) }}">My Formations</a></li>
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
    <!-- Header Area End -->

    <div class="main-banner" id="top">
        <div class="container">
          <div class="row">
            <div class="col-lg-12">
              <div class="owl-carousel owl-banner">
                <div class="item item-4">
                  <div class="header-text">
                    <h2>Result of formation:</h2>
                    <p>Your result in Formation</p>
                  </div>
                </div> 
              </div>
            </div>
          </div>
        </div>
    </div>
    <section class="section courses" id="courses">
        <div class="container">

            <div class="site-section">
                <div class="container">
                    <div class="row">
                        
                    </div>
                    <div style="color: rgb(0, 0, 0)">
                        <div class="row">
                        <h2>Certificate for {{ $certificat->nom }} {{ $certificat->prenom }}</h2><br>
                        <p>Score: {{ $certificat->note }} %</p><br>
                         @if ($certificat->note>50) 
                           <a href="{{ route('downloadCertificate', $quiz_id) }}" class="btn btn-primary mt-3">Download Certificate</a>
                         @endif 
                    </div>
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
    <script src="{{ asset('vendors/frontend/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendors/frontend/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/isotope.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/counter.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/custom.js') }}"></script>
</body>

</html>
