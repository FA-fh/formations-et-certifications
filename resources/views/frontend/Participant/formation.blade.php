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
    <link rel="stylesheet"href="{{asset('assets/frontend/css/swiper-bundle.min.css')}}"/>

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
    <div>
        <h2 class="titre">{{ $formation->title }}</h2>
        
    </div>
    <div>
      <h3>Trainer: {{ $formation->formateur->nom }} {{ $formation->formateur->prenom }}</h3>
    </div>
    </div>
  </div>
  <section class="section courses" id="courses">
    <div class="container">
        @foreach($formation->cours as $cours)
            @foreach($cours->chapitres as $index => $chapitre)
            <div class="course-section">
                <img src="{{ asset($chapitre->image) }}" alt="Chapitre {{$index + 1}}" class="img-fluid">
                <div>
                    <h2>Chapitre {{$index + 1}}: {{$chapitre->chapitre}}</h2>
                    <p>In this chapter {{$index + 1}}, You will explore the key concepts and essential insights related to the topic at hand. Through detailed explanations and practical examples, you will gain a deeper understanding and be well-equipped to apply this knowledge effectively. Let's delve into the subject and discover the intricacies that lie within.</p>
                </div>
            </div>
            @endforeach
        @endforeach
        <div class="quiz-section">
            <h2>Quiz</h2>
            <p>Test your knowledge with our quiz!</p>
        </div>
    </div>
    <br>
    @if($formation->cours->first()->chapitres->isNotEmpty())
        <a href="{{ route('chapitre', ['formation_id' => $formation->id, 'id' => $participant->id, 'chapitre_id' => $formation->cours->first()->chapitres->first()->id]) }}">
            <button class="btn3">Take Formation</button>
        </a>
    @endif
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