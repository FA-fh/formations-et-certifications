<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="{{asset('assets/frontend/css/googleapis.css')}}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <title>Participant | Formation</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('vendors/frontend/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('assets/frontend/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/templatemo-scholar.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style2.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style3.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/swiper-bundle.min.css')}}"/>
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
                    <a href="/participant" class="logo">
                        <h1>ACADEMIX</h1>
                        <!--<img src="assets/images/logo.png" alt="logo academix" class="icon-logo">-->
                    </a>
                    <!-- ** Logo End ** -->
                    <!-- ** Menu Start ** -->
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
<!-- ** Header Area End ** -->

<div class="main-banner" id="top">
    <div class="container">
    </div>
</div>
@php
  $participant_id = session('participant_id');
@endphp
<section class="section courses" id="courses">
    <div class="container">
        {{ session('participant_id') }} 
        @if($chapter)
            <h1 id="chapter-title">Chapitre {{$chapter->id}}: {{$chapter->chapitre}}</h1>
            <br><br>
            <div class="row">
                <div class="col-md-6 d-flex align-items-center">
                    <div class="picture">
                        <p id="chapter-picture"><img src="{{ asset($chapter->image) }}" alt="Chapitre" class="img-fluid"></p>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <div class="content">
                        <p id="chapter-content" style="font-size: 1.3em; padding-left: 10px; text-align: justify; text-indent: 20px; text-align: left;">{{$chapter->contenu}}</p>
                    </div>
                </div>
            </div>
            <br><br>
            @if($nextChapter)
                <div class="next-btn">
                    <a href="{{ route('chapitre', ['formation_id' => $chapter->cours->formation_id, 'id' => $participant->id, 'chapitre_id' => $nextChapter->id]) }}" class="btn btn-primary">Next Chapter</a>
                </div>
            @else
                <div class="quiz-btn">
                    <a href="/quiz/{{$chapter->cours_id}}/{{$participant->id}}" class="btn btn-success">Start Quiz</a>
                </div>
            @endif
        @else
            <p>Chapter not found.</p>
        @endif
    </div>
</section>


{{-- <section class="section courses" id="courses">
    <div class="container">
        {{ session('participant_id') }} 
        @if($chapter)
            <h1 id="chapter-title">Chapitre {{$chapter->id}}: {{$chapter->chapitre}}</h1>
            <br><br>
            <div class="col-md-6">
              <div class="picture">
                <p id="chapter-picture"><img src="{{ asset($chapter->image) }}" alt="Chapitre" class="img-fluid"></p>
              </div>
            </div>
            <br><br>
            <div class="col-md-6">
              <div class="content">
                <p id="chapter-content">{{$chapter->contenu}}</p>
            </div>
            </div>
            <br><br>
            @if($nextChapter)
                <div class="next-btn">
                    <a href="{{ route('chapitre', ['formation_id' => $chapter->cours->formation_id, 'id' => $participant->id, 'chapitre_id' => $nextChapter->id]) }}" class="btn btn-primary">Next Chapter</a>
                </div>
            @else
                <div class="quiz-btn">
                    <a href="/quiz/{{$chapter->cours_id}}/{{$participant->id}}" class="btn btn-success">Start Quiz</a>
                </div>
            @endif
        @else
            <p>Chapter not found.</p>
        @endif
    </div>
</section> --}}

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
