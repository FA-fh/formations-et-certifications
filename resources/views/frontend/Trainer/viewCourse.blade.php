<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="{{ asset('assets/frontend/css/googleapis2.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/logo.png') }}">
    <title>View Course | ACADEMIX</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendors/frontend/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/templatemo-scholar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style1.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper-bundle.min2.css') }}"/>
</head>

<body>
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <a href="/Trainer" class="logo">
                            <h1>ACADEMIX</h1>
                        </a>
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="{{ route('Trainer', ['id' => $format->id]) }}" >Home</a></li>
                            <li class="scroll-to-section"><a href="{{ route('manageformations', ['id' => $format->id]) }}" class="active">Manage Formations</a></li>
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

    <div class="main-banner" id="top"></div>

    <section>
        <div class="section events" id="events">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-20">
                        <h2>Chapters</h2>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Chapter</th>
                                    <th>Content</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($formation->cours as $cours)
                                    @foreach ($cours->chapitres as $chapitre)
                                        <tr>
                                            <td>{{ $chapitre->chapitre }}</td>
                                            <td>{{ $chapitre->contenu }}</td>
                                            <td><img src="{{ $chapitre->image }}" alt="Chapter Image"></td>
                                            <td>
                                                <a href="#" class="editChapterLink" data-toggle="modal" data-target="#editChapterModal" data-id="{{ $chapitre->id }}" data-chapitre="{{ $chapitre->chapitre }}" data-contenu="{{ $chapitre->contenu }}">Edit</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>

                        <a href="{{ route('manageformations', ['id' => $formation->id]) }}" class="btn btn-primary">Back to Formations</a>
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

    <!-- Modal -->
    <div class="modal fade" id="editChapterModal" tabindex="-1" aria-labelledby="editChapterModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editChapterModalLabel">Edit Chapter</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Form for editing chapter -->
                    <form id="editChapterForm">
                        @csrf
                        <label for="editChapterName">Chapter Name:</label>
                        <input type="text" id="editChapterName" name="editChapterName" class="form-control">
                        <label for="editChapterContent">Content:</label>
                        <textarea id="editChapterContent" name="editChapterContent" class="form-control"></textarea>
                        <!-- Add other fields as needed for editing -->
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveChapterChanges">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendors/frontend/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendors/frontend/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/isotope.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/counter.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/custom.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Triggered when the editChapterLink is clicked
            $('.editChapterLink').on('click', function() {
                var id = $(this).data('id');
                var chapitre = $(this).data('chapitre');
                var contenu = $(this).data('contenu');

                // Populate the modal fields with chapter data
                $('#editChapterForm').attr('action', '/chapitre/' + id);
                $('#editChapterName').val(chapitre);
                $('#editChapterContent').val(contenu);
            });

            // Triggered when the "Save changes" button is clicked
            $('#saveChapterChanges').on('click', function() {
                $('#editChapterForm').submit(); // Submit the form
            });
        });
    </script>
</body>

</html>
