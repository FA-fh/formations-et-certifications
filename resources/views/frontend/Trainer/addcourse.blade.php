<!DOCTYPE html>
<html lang="en">

   <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="{{asset('assets/frontend/css/googleapis.css')}}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <title>Add Course | Trainer</title>

    <!-- Bootstrap core CSS -->
    <link href="{{asset('vendors/frontend/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('assets/frontend/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/templatemo-scholar.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/css/style1.css')}}">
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
                <a href="#" class="logo">
                  <h1>ACADEMIX</h1>
                </a>
                <!-- ** Logo End ** -->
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
                    <div class="item item-0">
                        <div class="txt1">
                            <h2 style="color: black">Add Course</h2>
                            <form id="addCourseForm" action="{{ route('addcourse') }}" method="POST" enctype="multipart/form-data">
                              @csrf
                              <input type="hidden" name="cours_id" value="{{ $cours->id }}"> <!-- Assuming $cours is passed to the view -->
                              @for ($i = 1; $i <= 3; $i++)
                                  <h3>Chapitre {{ $i }}:</h3>
                                <div class="form-group">
                                  <br>
                                  <div class="form-group">
                                      <label for="chapitre{{ $i }}">Chapitre Title</label>
                                      <input type="text" class="form-control" id="chapitre{{ $i }}" name="chapitres[{{ $i }}][chapitre]" required>
                                      <br>
                                    </div>
                                  <div class="form-group">
                                      <label for="contenu{{ $i }}">Content</label>
                                      <textarea class="form-control" id="contenu{{ $i }}" name="chapitres[{{ $i }}][contenu]" required></textarea>
                                      <br>
                                    </div>
                                  <div class="form-group">
                                      <label for="image{{ $i }}">Image</label>
                                      <input type="file" class="form-control-file" id="image{{ $i }}" name="chapitres[{{ $i }}][image]" accept="image/*" required>
                                      <br>
                                    </div>
                                  <hr>
                                  <br>
                                </div>
                              @endfor
                              <button type="submit" class="btn3">Add Course</button>
                          </form>
                          
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  <div>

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