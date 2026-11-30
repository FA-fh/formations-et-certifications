<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="{{asset('assets/frontend/css/googleapis.css')}}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{asset('assets/frontend/images/logo.png')}}">
    <title>Academix | Expand Your Horizons, Certify Your Skills</title>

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
                    <!-- ***** Search Start ***** -->
                    <div class="search-input">
                      <form id="search" action="#" onsubmit="handleSearch(event)">
                        <input type="text" placeholder="Type Something" id="searchText" name="searchKeyword" />
                        <i class="fa fa-search" onclick="handleSearch(event)"></i>
                      </form>
                    </div>
                    <!-- ***** Search End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                      <li class="scroll-to-section"><a href="/"class="active">Home</a></li>
                      <li class="scroll-to-section"><a href="/services">Services</a></li>
                      <li class="scroll-to-section"><a href="/formations">Formations</a></li>
                      <li class="scroll-to-section"><a href="/team">Team</a></li>
                      <li class="scroll-to-section"><a href="/contact">contact</a></li>
                      <li class="scroll-to-section "><label class="popup">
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
                <span class="category">Our Formations</span>
                <h2>Explore our diverse courses with Academix</h2>
                <p>Academix's courses, led by industry experts, equip you with the skills and knowledge you need to succeed. Whether you're starting a new career or enhancing your expertise, our flexible and accessible formations are tailored to your goals. Start your journey with us today.</p>
                <div class="buttons">
                  <div class="main-button">
                    <a href="/authentification">Register Now!</a>
                  </div>
                  <div class="icon-button">
                    <a href="/services"><i class="fa fa-play"></i> What's Academix?</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="item item-2">
              <div class="header-text">
                <span class="category">Best Result</span>
                <h2>Get the best result out of your effort</h2>
                <p>At Academix, we're dedicated to ensuring that your efforts lead to exceptional outcomes. Our courses are designed to provide you with the knowledge and skills you need to succeed. With our expert instructors and personalized support, you'll be on track to achieve your goals and make the most of your learning journey.</p>
                <div class="buttons">
                  <div class="main-button">
                    <a href="/authentification">Register Now!</a>
                  </div>
                  <div class="icon-button">
                    <a href="#"><i class="fa fa-play"></i> What's the best result?</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="item item-3">
              <div class="header-text">
                <span class="category">Online Learning</span>
                <h2>Online Learning helps you save the time</h2>
                <p>Online learning with Academix helps you save time. Our flexible courses allow you to study at your own pace, eliminating the need for travel and providing convenient access to valuable knowledge and skills. Streamline your learning experience and make the most of every moment with Academix's online platform.</p>
                <div class="buttons">
                  <div class="main-button">
                    <a href="/authentification">Register Now!</a>
                  </div>
                  <div class="icon-button">
                    <a href="/services"><i class="fa fa-play"></i> What's Online Course?</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="services section" id="services">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-md-6">
          <div class="service-item">
            <div class="icon">
              <img src="{{asset('assets/frontend/images/service-03.png')}}" alt="online degrees">
            </div>
            <div class="main-content">
              <h4>Online Certifications</h4>
              <p>Expand your skill set with our online courses and receive a certification upon successful completion of each program, at no additional cost.</p>
              <div class="main-button">
                <a href="/formations">Read More</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="service-item">
            <div class="icon">
              <img src="{{asset('assets/frontend/images/service-02.png')}}" alt="short courses">
            </div>
            <div class="main-content">
              <h4>Flexible Learning</h4>
              <p>Explore a range of courses, switch between topics with ease, and personalize your learning journey according to your needs.</p>
              <div class="main-button">
                <a href="/services">Read More</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="service-item">
            <div class="icon">
              <img src="{{asset('assets/frontend/images/service-01.png')}}" alt="web experts">
            </div>
            <div class="main-content">
              <h4>Learn What You Want</h4>
              <p>Explore all trending topics or topics that interest you, take into account the prerequisites, and refine your skills to perfection.</p>
              <div class="main-button">
                <a href="/formations">Read More</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="section about-us">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 offset-lg-1">
          <div class="accordion" id="accordionExample">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  Where shall we begin?
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  <p>To begin your journey with Academix, simply explore our course catalog and select the program that aligns with your goals and interests. Once you've found the right course, you can enroll online and start learning at your own pace.</p>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  How do we work together?
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  <p>At Academix, we prioritize collaboration and support throughout your learning experience. Our courses feature interactive online modules, live sessions with instructors, and opportunities for peer interaction. Additionally, our dedicated support team is available to assist you every step of the way.</p>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  Why ACADEMIX is the best?
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  <p>Academix stands out as the premier choice for training and certification due to our commitment to quality, flexibility, and student success. Our expert instructors, comprehensive curriculum, and cutting-edge learning platform ensure that you receive a top-notch education that prepares you for success in your chosen field.</p>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                  Do you offer certifications upon course completion?
                </button>
              </h2>
              <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  <p>Yes! We provide certificates of completion for all our courses. These certificates are a testament to your dedication and effort in completing the course successfully. They can be a valuable addition to your resume and showcase your skills to potential employers.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5 align-self-center">
          <div class="section-heading">
            <h6>About Us</h6>
            <h2>What make us the best academy online?</h2>
            <p>At our online platform, we're redefining the way you learn and earn certifications. With a user-friendly interface, flexible scheduling options, and a vast array of courses to choose from, we make achieving your educational goals convenient and accessible. Whether you're looking to advance your career or pursue a passion, our platform is your gateway to success. Join us today and embark on your journey to excellence.</p>
            <div class="main-button">
              <a href="/authentification">Join Us </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <section class="section courses" id="courses">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-heading">
                    <h6>Latest Courses</h6>
                    <h2>Latest Courses</h2>
                </div>
            </div>
        </div>
        <ul class="event_filter">
          <li>
              <a class="is_active" href="#!" data-filter="*">Show All</a>
          </li>
          @foreach($formations->unique('formateur.specialité') as $formation)
          <li>
              <a href="#!" data-filter=".{{ $formation->formateur->specialité }}">{{ $formation->formateur->specialité }}</a>
          </li>
          @endforeach
      </ul>
        <div class="row event_box">
            @foreach($formations as $formation)
            <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 {{ $formation->formateur->specialité }}">
                <div class="events_item">
                    <div class="thumb">
                        <a href="/authentification"><img src="{{ asset($formation->picture) }}" alt=""></a>
                        <span class="category">{{ $formation->formateur->specialité }}</span>
                        <span class="price"><h6>Free</h6></span>
                    </div>
                    <div class="down-content">
                        <span class="author">{{ $formation->formateur->nom }} {{ $formation->formateur->prenom }}</span>
                        <h4>{{ $formation->title }}</h4>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


  <div class="section fun-facts">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="wrapper">
            <div class="row">
              <div class="col-lg-3 col-md-6">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="150" data-speed="1000"></h2>
                   <p class="count-text ">Happy Students</p>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="804" data-speed="1000"></h2>
                  <p class="count-text ">Course Hours</p>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="50" data-speed="1000"></h2>
                  <p class="count-text ">Employed Students</p>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="counter end">
                  <h2 class="timer count-title count-number" data-to="15" data-speed="1000"></h2>
                  <p class="count-text ">Years Experience</p>
                </div>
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
 

  <div class="section testimonials">
    <div class="container">
      <div class="row">
        <div class="col-lg-7">
          <div class="owl-carousel owl-testimonials">
            <div class="item">
              <p>“Enrolling in courses with Academix was a game-changer for my career. The instructors were knowledgeable and engaging, and the material was presented in a clear and concise manner.”</p>
              <div class="author">
                <img src="{{asset('assets/frontend/images/testimonial.jpg')}}" alt="">
                <span class="category">Student</span>
                <h4>Sarah J</h4>
              </div>
            </div>
            <div class="item">
              <p>“I highly recommend Academix for anyone looking to upskill or gain certification. The flexibility of online learning combined with the expertise of the instructors made the experience truly valuable.”</p>
              <div class="author">
                <img src="{{asset('assets/frontend/images/testimonial.jpg')}}" alt="">
                <span class="category">Student</span>
                <h4>John M</h4>
              </div>
            </div>
            <div class="item">
              <p>“Thanks to the courses I took with Academix, I was able to advance in my field and secure a promotion. The support team was always responsive, and the content was relevant and up-to-date.”</p>
              <div class="author">
                <img src="{{asset('assets/frontend/images/testimonial.jpg')}}" alt="">
                <span class="category">Student</span>
                <h4>Emily R</h4>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5 align-self-center">
          <div class="section-heading">
            <h6>TESTIMONIALS</h6>
            <h2>What they say about us?</h2>
            <p>Find out why learners trust Academix. Discover testimonials from those who have succeeded with our training and certification courses.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-us section" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-lg-6  align-self-center">
          <div class="section-heading">
            <!-- <h6>Contact Us</h6> -->
            <h2>Feel free to contact us anytime</h2>
            <p>At Academix, your success is our priority. Don't hesitate to get in touch with us at any time. Whether you have inquiries about our courses, need assistance navigating our platform, or have feedback to share, we're here to help. Reach out to our friendly team, and let's embark on your learning journey together.</p>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="contact-us-content">
            <!-- Error and Success Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <!-- Contact Form -->
            <form id="contact-form" action="{{ route('contact.store') }}" method="POST">
              @csrf
              <div class="row">
                  <div class="col-lg-12">
                      <fieldset>
                          <input type="text" name="nom" id="nom" placeholder="Your Name..." autocomplete="on" required>
                      </fieldset>
                  </div>
                  <div class="col-lg-12">
                      <fieldset>
                          <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your E-mail..." required>
                      </fieldset>
                  </div>
                  <div class="col-lg-12">
                      <fieldset>
                          <textarea name="message" id="message" placeholder="Your Message"></textarea>
                      </fieldset>
                  </div>
                  <div class="col-lg-12">
                      <fieldset>
                          <button type="submit" id="form-submit" class="orange-button">Send Message Now</button>
                      </fieldset>
                  </div>
              </div>
          </form>
          
          </div>
        </div>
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