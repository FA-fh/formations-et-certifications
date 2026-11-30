<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/frontend/css/googleapis.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/logo.png') }}">
    <title>Participant | Quiz</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendors/frontend/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/templatemo-scholar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper-bundle.min.css') }}">
</head>

<body>

    <!-- Preloader Start -->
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
    <!-- Preloader End -->

    <!-- Header Area Start -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- Logo Start -->
                        <a href="/participant" class="logo">
                            <h1>ACADEMIX</h1>
                        </a>
                        <!-- Logo End -->

                        <!-- Menu Start -->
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
    <!-- Header Area End -->

    <div class="main-banner" id="top">
        <div class="container"></div>
    </div>

    <section class="section courses" id="courses">
        <div class="container">

            <div class="site-section">
                <div class="container">
                    <div class="row">
                        <div>
                            <div id="quiz-description">
                                <h3 class="text-black">Quiz Description</h3>
                                <p>
                                    <strong class="text-black mr-3">Date:</strong> 2024
                                </p>
                                <p>Test your expertise with our online quiz focused on styling and layout techniques for web development. From selectors and specificity to responsive design and frameworks, this exam covers a wide range of topics to evaluate your knowledge and refine your ability to create visually appealing and responsive websites.</p>
                                <p class="mt-4"><a href="#" class="btn btn-primary" onclick="startQuiz()">Start</a></p>
                            </div>
                        </div>
                    </div>
                    <div style="color: black">
                        <div class="row">
                            <div id="quiz-questions" style="display: none;">
                                <br>
                                <h3 class="text-black">Questions</h3>
                                <br>
                                <form id="quiz-form" action="{{ route('submitAnswer', ['id' => $id]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                                    @foreach($quiz->questions as $index => $question)
                                        <div class="border p-3 mb-4">
                                            <h4>Question {{ $index + 1 }}: {{ $question->intitulé }}</h4><br>
                                            <select class="form-select" name="options[{{ $question->id }}]">
                                                @foreach($question->options as $optionIndex => $option) index dakhla m3a option wach tkoun hiya li 2trat 3la option selectione?
                                                    <option value="{{ $option->option }}"> {{ $optionIndex + 1 }}. {{ $option->option }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endforeach
                                    <button type="submit" class="btn btn-primary mt-3">Finish Quiz</button>
                                </form>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JavaScript for Timer and Quiz -->
    <script>
        function startQuiz() {
            document.getElementById('quiz-description').style.display = 'none';
            document.getElementById('quiz-questions').style.display = 'block';
            document.getElementById('timer-container').style.display = 'block';

            var timer = 1800, // 30 minutes in seconds
                display = document.querySelector('#timer');
            startTimer(timer, display);
        }

    </script>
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
