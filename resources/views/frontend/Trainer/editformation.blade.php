<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="{{asset('assets/frontend/css/googleapis2.css')}}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <title>Trainer Area | Edit Formation</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('vendors/frontend/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('assets/frontend/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/templatemo-scholar.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/swiper-bundle.min2.css')}}"/>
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
                            <li class="scroll-to-section"><a href="{{ route('Trainer', ['id' => $format->id]) }}" >Home</a></li>
                            <li class="scroll-to-section"><a href="{{ route('manageformations', ['id' => $format->id]) }}" class="active">Manage Formations</a></li>
                            <li class="scroll-to-section"><a href="{{ route('managecertifications', ['id' => $format->id]) }}">Participants List</a></li>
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
                                <h2>Trainer Hub: Edit Formation</h2>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <section class="section courses" id="courses">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-13">
                    <h1>Edit Formation</h1>
                    <br>
                    <form action="{{ route('updateFormation', ['id' => $formation->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="title">Title:</label>
                            <input type="text" id="title" name="title" class="form-control" value="{{ $formation->title }}" required>
                        </div><br>
                        <div class="form-group">
                            <label for="description">Description:</label>
                            <textarea id="description" name="description" class="form-control" rows="8" required>{{ $formation->description }}</textarea>
                        </div><br>
                        <div class="form-group">
                            <label for="picture">Picture:</label>
                            <input type="file" id="picture" name="picture" class="form-control-file" value="{{ $formation->picture }}">
                        </div><br>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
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
    <script src="{{asset('vendors/frontend/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendors/frontend/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/frontend/js/isotope.min.js')}}"></script>
    <script src="{{asset('assets/frontend/js/owl-carousel.js')}}"></script>
    <script src="{{asset('assets/frontend/js/counter.js')}}"></script>
    <script src="{{asset('assets/frontend/js/custom.js')}}"></script>
</body>
</html>
