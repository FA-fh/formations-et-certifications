<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="{{asset('assets/frontend/css/googleapis.css')}}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <title>Participant | All Formations</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('vendors/frontend/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('assets/frontend/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/templatemo-scholar.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style.css')}}">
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
                      <li class="scroll-to-section"><a href="{{ route('allformations', ['id' => $participant->id]) }}" class="active">Formations</a></li>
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
  @php
  $participant_id = session('participant_id');
  @endphp
  <div class="main-banner" id="top">
    <div class="container">
      {{ session('participant_id') }} 
      <div class="row">
        <div class="col-lg-12">
          <div class="owl-carousel owl-banner">
            <div class="item item-3">
              <div class="header-text">
                <h2>Here you can explore all formations. </h2>
                <p>Exploring, Learning.</p>
              </div>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </div>
  <section class="section courses" id="courses" >
    <div class="container">
        <div class="row event_box">
          @foreach($formations as $formation)
          <a href="{{ route('formation', ['formation_id' => $formation->id , 'id' => $participant->id]) }}">
            <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 data">
              <br><br>
              <div class="events_item">
                  <div class="thumb">
                    <a href="{{ route('formation', ['formation_id' => $formation->id , 'id' => $participant->id]) }}"><img src="{{ asset($formation->picture) }}" alt="Image"></a>
                      <span class="category">{{ $formation->formateur->specialité }}</span>
                      <span class="price"><h6>FREE</h6></span>
                  </div>
                  <div class="down-content">
                      <span class="author">{{ $formation->formateur->nom }} {{ $formation->formateur->prenom }}</span> <!-- Display speciality here -->
                      <h4>{{ $formation->title }}</h4>
                  </div>
              </div>
            </div>
          </a>
          @endforeach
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