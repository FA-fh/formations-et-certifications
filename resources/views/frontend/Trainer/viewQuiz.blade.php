<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="{{asset('assets/frontend/css/googleapis2.css')}}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <title>View Quiz | ACADEMIX</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('vendors/frontend/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('assets/frontend/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/templatemo-scholar.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style1.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/swiper-bundle.min2.css')}}"/>
</head>
<body>
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <a href="/Trainer" class="logo">
                            <h1>ACADEMIX</h1>
                        </a>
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
    <div class="main-banner" id="top"></div>
    <section>
        <div class="section events" id="events">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-20">
                        <h1>Quiz for {{ $quiz->formation->title }}</h1>
                        @foreach ($quiz->questions as $question)
                        <div>
                            <h3>{{ $question->intitulé }}</h3>
                            <p>Score: {{ $question->score }}</p>
                            <p>Answer: {{ $question->réponse }}</p>
                            <ul>
                                @foreach ($question->options as $option)
                                <li>{{ $option->option }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endforeach
                        <a href="{{ route('manageformations', ['id' => $formation->id]) }}" class="btn btn-primary">Back to Formations</a>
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
    <script src="{{asset('vendors/frontend/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendors/frontend/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/frontend/js/isotope.min.js')}}"></script>
    <script src="{{asset('assets/frontend/js/owl-carousel.js')}}"></script>
    <script src="{{asset('assets/frontend/js/counter.js')}}"></script>
    <script src="{{asset('assets/frontend/js/custom.js')}}"></script>
</body>
</html>
