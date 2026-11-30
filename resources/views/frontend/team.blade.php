<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  
  <link href="{{asset('assets/frontend/css/googleapis.css')}}" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
  <title>Academix | Team</title>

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

    <!-- ***** Preloader Start ***** -->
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
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
              <nav class="main-nav">
              <!-- ***** Logo Start ***** -->
              <a href="/" class="logo">
                  <h1>ACADEMIX</h1>
                  <!--<img src="assets/images/logo.png" alt="logo academix" class="icon-logo">-->
              </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Serach Start ***** -->
            <div class="search-input">
              <form id="search" action="#" onsubmit="handleSearch(event)">
                <input type="text" placeholder="Type Something" id="searchText" name="searchKeyword" />
                <i class="fa fa-search" onclick="handleSearch(event)"></i>
              </form>
            </div>
            <!-- ***** Serach Start ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                      <li class="scroll-to-section"><a href="/">Home</a></li>
                      <li class="scroll-to-section"><a href="/services">Services</a></li>
                      <li class="scroll-to-section"><a href="/formations">Formations</a></li>
                      <li class="scroll-to-section"><a href="/team" class="active">Team</a></li>
                      <li class="scroll-to-section"><a href="/contact">contact</a></li>
                      <li class="scroll-to-section " ><label class="popup">
                        <input type="checkbox" class="dropdown">
                        <div class="burger" tabindex="0">
                          <span></span>
                          <span></span>
                          <span></span>
                        </div>
                        <nav class="popup-window">
                          <legend>Participant</legend>
                          <ul>
                            <li>
                              <a href="/authenticationP"><button>
                                <svg stroke-linejoin="round" stroke-linecap="round" stroke-width="2" stroke="currentColor" fill="none" viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                  <circle r="4" cy="7" cx="9"></circle>
                                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                <span class="spann">Start my registration</span>
                              </button></a>
                            </li>
                          </ul>
                          <hr>
                          <legend>Training Manager</legend>
                          <ul>
                            <li>
                              <a href="/authenticationF"><button>
                                <svg stroke-linejoin="round" stroke-linecap="round" stroke-width="2" stroke="currentColor" fill="none" viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                  <circle r="4" cy="7" cx="9"></circle>
                                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                <span class="spann">Explore the training manager area</span>
                              </button></a>
                            </li>
                          </ul>
                        </nav>
                      </label>
                      </li>
                  </ul>   
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="main-banner" id="top">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="owl-carousel owl-banner">
            <div class="item item-1">
              <div class="header-text">
                <h2>Introducing Our Dedicated Team</h2>
                <p>Get to know the passionate professionals behind our training and certification programs, dedicated to guiding you towards success in your professional journey.</p>
              </div>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="team section" id="team">
    <div class="container">
        <div class="row">
            @foreach($formateurs as $formateur)
            <div class="col-lg-3 col-md-6">
                <div class="team-member">
                    <div class="main-content">
                        <img src="{{ asset('assets/frontend/images/testimonial1.png') }}" alt="">
                        <span class="category">{{ $formateur->specialité }}</span>
                        <h4>{{ $formateur->nom }} {{ $formateur->prenom }}</h4>
                        <p>Meet our {{ $formateur->specialité }} maestro, {{ $formateur->nom }} , who navigates the complex terrain of data with finesse. With years of industry experience, he leads you through the intricacies of technology and innovation. Dive into a world where insights meet expertise under his expert guidance.</p>
                        <ul class="social-icons">
                            <li><a ><i class="fab fa-facebook"></i></a></li>
                            <li><a ><i class="fab fa-twitter"></i></a></li>
                            <li><a ><i class="fab fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div> 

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
  <script>
    function handleSearch(event) {
      event.preventDefault();
      const keyword = document.getElementById('searchText').value.toLowerCase();
      const elements = document.querySelectorAll('.events_item');
      let found = false;

      elements.forEach(el => {
        const text = el.innerText.toLowerCase();
        if (text.includes(keyword)) {
          el.scrollIntoView({ behavior: 'smooth' });
          el.style.border = '2px solid red';
          found = true;
        } else {
          el.style.border = 'none';
        }
      });

      if (!found) {
        alert('No results found.');
      }
    }
  </script>

  </body>
</html>