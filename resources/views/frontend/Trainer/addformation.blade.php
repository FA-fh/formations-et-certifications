<!DOCTYPE html>
<html lang="en">

   <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="{{asset('assets/frontend/css/googleapis.css')}}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <title>Add Formation | Trainer</title>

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
                  <!--<img src="assets/images/logo.png" alt="logo academix" class="icon-logo">-->
                </a>
                <!-- ** Logo End ** -->
                <!-- ** Menu Start ** -->
                <ul class="nav">
                  <li class="scroll-to-section"><a href="{{ route('Trainer', ['id' => $format->id]) }}" >Home</a></li>
                  <li class="scroll-to-section"><a href="{{ route('manageformations', ['id' => $format->id]) }}">Manage Formations</a></li>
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

  <div class="main-banner" id="top">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
            <div class="item item-0">
              <div class="txt1">
                <section class="add-formation">
                  <div class="container">
                   <h2>Add Formation</h2>
                    <!-- Form for adding a new formation -->
                    <form id="addFormationForm" action="{{ route('addformation', ['id' => $id]) }}" method="post" enctype="multipart/form-data">
                      @csrf
                      <table>
                        <tr>
                          <td><label for="title">Title</label></td>
                          <td><input type="text" id="title" name="title"></td>
                        </tr>
                        <tr>
                          <td><label for="description">Description</label></td>
                          <td><textarea id="description" name="description"></textarea></td>
                        </tr>
                        <tr>
                          <td><label for="picture">Image</label></td>
                          <td><input type="file" id="picture" name="picture" accept="image/*"></td>
                        </tr>
                        <tr>
                          <td><button type="submit" class="add-course-btn">Add Course</button></td>
                        </tr>
                      </table>
                    </form>
                  </div>
                </section>
              </div>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </div>
  <div>
    
    <!-- Section for adding a new formation -->
    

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