<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="{{asset('assets/frontend/css/googleapis2.css')}}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <title>Manage Formation | ACADEMIX</title>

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
                            <!--<img src="assets/images/logo.png" alt="logo academix" class="icon-logo">-->
                        </a>
                        <!-- ** Logo End ** -->
                        <!-- ** Menu Start ** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="{{ route('Trainer', ['id' => $format->id]) }}" >Home</a></li>
                            <li class="scroll-to-section"><a href="{{ route('manageformations', ['id' => $format->id]) }}" class="active">Manage Formations</a></li>
                            <li class="scroll-to-section"><a href="{{ route('managecertifications', ['id' => $format->id]) }}" >Participants List</a></li>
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
              <div class="owl-carousel owl-banner">
                <div class="item item-5">
                  <div class="header-text">
                    <h2>Trainer Hub: Manage All Your Formations</h2>
                    <p>Explore All the Formations you create and see their chapters and Quiz.</p>
                  </div>
                </div> 
              </div>
            </div>
          </div>
        </div>
    </div>
    <!-- Add a section for managing formations -->
    @php
    $formateur_id = session('formateur_id');
    @endphp
    <section>
        <div class="section events" id="events">
            <div class="container">
                {{ session('formateur_id') }} 
                <div class="row">
                    <div class="col-lg-12 col-md-20">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Date</th>
                                    <th>Course</th>
                                    <th>Quiz</th>
                                    <th colspan="2">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($formations as $formation)
                                <tr>
                                    <td><img src="{{ asset($formation->picture) }}" alt="" style="width: 100px; height: auto;"></td>
                                    <td>{{ $formation->title }}</td>
                                    <td>{{ $formation->formateur->specialité }}</td>
                                    <td>{{ $formation->created_at->format('Y-m-d') }}</td>
                                    <td><a href="{{ route('viewcourse', ['id' => $formation->id]) }}" class="btn btn-primary">View Course</a></td>
                                    <td><a href="{{ route('viewquiz', ['id' => $formation->id]) }}" class="btn btn-primary">View Quiz</a></td>
                                    <td>
                                        <a href="{{ route('deleteFormation', ['id' => $formation->id]) }}" class="btn btn-danger">Delete</a>
                                    </td>
                                    <td>
                                        <a href="{{ route('editFormation', ['id' => $formation->id]) }}" class="btn btn-primary">Edit</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="text-center">
                            <a href="{{ route('showaddformation', ['formateur_id' => $format->id, 'id' => $id]) }}"><button class="btn1 btn-success">Add Formation</button></a>
                        </div>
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
    <!-- Bootstrap core JavaScript -->
    <script src="{{asset('vendors/frontend/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendors/frontend/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/frontend/js/isotope.min.js')}}"></script>
    <script src="{{asset('assets/frontend/js/owl-carousel.js')}}"></script>
    <script src="{{asset('assets/frontend/js/counter.js')}}"></script>
    <script src="{{asset('assets/frontend/js/custom.js')}}"></script>

</body>
</html>
