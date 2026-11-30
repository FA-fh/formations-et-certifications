<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="{{ asset('assets/frontend/css/googleapis2.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/logo.png') }}">
    <title>Trainer Profile | ACADEMIX</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendors/frontend/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/templatemo-scholar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper-bundle.min2.css') }}"/>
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
                        </a>
                        <!-- ** Logo End ** -->
                        <!-- ** Menu Start ** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="/Trainer">Home</a></li>
                            <li class="scroll-to-section"><a href="/manageformations">Manage Formations</a></li>
                            <li class="scroll-to-section"><a href="/managecertifications">Manage Certifications</a></li>
                            <li class="scroll-to-section"><a href="/profile/{{ $formateur->id }}">Profile</a></li>
                            <li class="scroll-to-section"><a href="/">Log Out</a></li>
                        </ul>
                        <!-- ** Menu End ** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ** Header Area End ** -->
    @php
    $formateur_id = session('formateur_id');
  @endphp
    <div class="main-banner" id="top">
        <div class="container">
            {{ session('formateur_id') }}
            <div class="row">
                <div class="col-lg-12">
                    <div class="owl-carousel owl-banner">
                        <div class="item item-1">
                            <div class="header-text">
                                <h2>Trainer Profile</h2>
                                <p>Welcome, {{ $formateur->prenom }} {{ $formateur->nom }}. Here is your profile information.</p>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="contact-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-form">
                        <form id="contact" action="" method="post">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Your Profile</h2>
                                </div>
                                    <div class="col-lg-6">
                                        <fieldset>
                                            <label for="nom">First Name:</label>
                                            <input type="text" id="nom" name="nom" value="{{ $formateur->nom }}" disabled>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-6">
                                        <fieldset>
                                            <label for="prenom">Last Name:</label>
                                            <input type="text" id="prenom" name="prenom" value="{{ $formateur->prenom }}" disabled>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-6">
                                        <fieldset>
                                            <label for="specialite">Speciality:</label>
                                            <input type="text" id="specialite" name="specialité" value="{{ $formateur->specialité }}" disabled>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-6">
                                        <fieldset>
                                            <label for="email">Email:</label>
                                            <input type="text" id="email" name="email" value="{{ $formateur->email }}" disabled>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-6">
                                        <fieldset>
                                            <label for="username">Username:</label>
                                            <input type="text" id="username" name="username" value="{{ $formateur->username }}" disabled>
                                        </fieldset>
                                    </div>
                            </div>
                        </form>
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
