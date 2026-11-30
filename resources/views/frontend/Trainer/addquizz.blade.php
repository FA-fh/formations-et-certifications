<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="{{ asset('assets/frontend/css/googleapis.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/logo.png') }}">
    <title>Add Quizz | Trainer</title>
    <link href="{{ asset('vendors/frontend/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/templatemo-scholar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style1.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/button.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper-bundle.min.css') }}"/>
</head>
<body>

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

<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="#" class="logo">
                        <h1>ACADEMIX</h1>
                    </a>
                    <!-- Removed scroll-to-section links if any -->
                </nav>
            </div>
        </div>
    </div>
</header>

<div class="main-banner" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                    <div class="item item-0">
                        <div class="txt1">
                            @php
                            $quiz_id = session('quiz_id');
                            @endphp
                            <div class="home-section">
                                <h3 id="titl1">Here you have to add at least 5 questions</h3>
                                <div class="quiz-container">
                                    <div class="quiz-details">
                                        <h2 id="listS">Enter Question Details</h2>
                                        <form id="questionForm" action="{{ route('addquiz') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="quiz_id" value="{{ $quiz_id }}">
 
                                            <label for="intitulé">Title of the question:</label><br>
                                            <input type="text" id="intitulé" name="intitulé" class="form-control"><br>
    
                                            <label for="score">Score:</label><br>
                                            <input type="number" id="score" name="score" min="1" class="form-control"><br>
    
                                            <label for="réponse">Answer:</label><br>
                                            <input type="text" id="réponse" name="réponse" class="form-control"><br>

                                            <label for="option1">Option 1:</label><br>
                                            <input type="text" id="option1" name="option1" class="form-control"><br>
    
                                            <label for="option2">Option 2:</label><br>
                                            <input type="text" id="option2" name="option2" class="form-control"><br>
    
                                            <label for="option3">Option 3:</label><br>
                                            <input type="text" id="option3" name="option3" class="form-control"><br>
    
                                            <label for="option4">Option 4:</label><br>
                                            <input type="text" id="option4" name="option4" class="form-control"><br><br>
    
                                            <div id="questionsContainer"></div>
                                            <button type="button" id="addQuestionBtn" class="btn">Add Question</button>
                                            <button type="button" onclick="checkAndCreateQuiz()" class="btn">Create Quiz</button>
                                        </form>
    
                                        <script>
                                            let questionCount = 0;
                                            document.getElementById('addQuestionBtn').addEventListener('click', function(event) {
                                                event.preventDefault();
    
                                                let formData = new FormData(document.getElementById('questionForm'));
                                                
                                                fetch('{{ route('addquiz') }}', {
                                                    method: 'POST',
                                                    body: formData
                                                })
                                                .then(response => response.json())
                                                .then(data => {
                                                    if (data.message === 'Success') {
                                                        alert('Question added successfully');
                                                        questionCount++;
                                                        document.getElementById('questionForm').reset();
                                                    } else {
                                                        alert('Error adding question');
                                                    }
                                                })
                                                .catch(error => {
                                                    console.error('Error:', error);
                                                    alert('Error adding question');
                                                });
                                            });
    
                                            function checkAndCreateQuiz() {
                                                if (questionCount >= 5) {
                                                    alert('Quiz created successfully');
                                                    window.location.href = '/Trainer/{id}';
                                                } else {
                                                    alert('You need to add at least 5 questions before creating the quiz.');
                                                }
                                            }
                                        </script>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('vendors/frontend/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendors/frontend/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/isotope.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/owl-carousel.js') }}"></script>
<script src="{{ asset('assets/frontend/js/counter.js') }}"></script>
<script src="{{ asset('assets/frontend/js/custom1.js') }}"></script>

</body>
</html>
