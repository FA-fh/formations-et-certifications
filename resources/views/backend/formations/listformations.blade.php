<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Academix Admin | Formations List</title>
  @if(Session::has('adminData'))
    <script type="text/javascript">
        window.location.href="{{url('admin/login')}}";
    </script>
  @endif
  <!-- plugins:css -->
  <link rel="stylesheet" href="{{asset('vendors/backend/feather/feather.css')}}">
  <link rel="stylesheet" href="{{asset('vendors/backend/ti-icons/css/themify-icons.css')}}">
  <link rel="stylesheet" href="{{asset('vendors/backend/css/vendor.bundle.base.css')}}">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="{{asset('vendors/backend/datatables.net-bs4/dataTables.bootstrap4.css')}}">
  <link rel="stylesheet" href="{{asset('vendors/backend/ti-icons/css/themify-icons.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('assets/backend/js/select.dataTables.min.css')}}">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="{{asset('assets/backend/css/vertical-layout-light/style.css')}}">
  <!-- endinject -->
  {{-- style added --}}
  <link rel="stylesheet" href="{{asset('assets/backend/css/style/style1.css')}}">
  <link rel="shortcut icon" href="{{asset('assets/backend/images/favicon.png')}}" />
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="/dashboard/{{ $admin->id }}"><img src="{{asset('assets/backend/images/logo.png')}}" class="mr-2" alt="logo"/></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="{{asset('assets/backend/images/faces/face28.jpg')}}" alt="profile"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item" href="/profile/{{ $admin->id }}">
                <i class="ti-settings text-primary"></i>
                Profile
              </a>
              <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="ti-power-off text-primary">
                  Log Out
                </i>
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
              </form>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <div class="theme-setting-wrapper">
        <div id="settings-trigger"><i class="ti-settings"></i></div>
        <div id="theme-settings" class="settings-panel">
          <i class="settings-close ti-close"></i>
          <p class="settings-heading">SIDEBAR SKINS</p>
          <div class="sidebar-bg-options selected" id="sidebar-light-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div>Light</div>
          <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark</div>
          <p class="settings-heading mt-2">HEADER SKINS</p>
          <div class="color-tiles mx-0 px-4">
            <div class="tiles success"></div>
            <div class="tiles warning"></div>
            <div class="tiles danger"></div>
            <div class="tiles info"></div>
            <div class="tiles dark"></div>
            <div class="tiles default"></div>
          </div>
        </div>
        <div id="right-sidebar" class="settings-panel">
          <i class="settings-close ti-close"></i>
        </div>
      </div>
      
      <!-- partial -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard', ['id' => $admin->id]) }}">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Home</span>
          </a>          
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class="icon-layout menu-icon"></i>
              <span class="menu-title">Participants</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('listparticipants', ['id' => $admin->id]) }}">List of Participant</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#form-elements" aria-expanded="false" aria-controls="form-elements">
              <i class="icon-columns menu-icon"></i>
              <span class="menu-title">Trainers</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="form-elements">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="{{ route('listtrainers', ['id' => $admin->id]) }}">List of Trainers</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
              <i class="icon-layout menu-icon"></i>
              <span class="menu-title">Visitors</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="#auth">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('listparticipants', ['id' => $admin->id]) }}">List of visitors</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
              <i class="icon-bar-graph menu-icon"></i>
              <span class="menu-title">Formations</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="charts">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('listformations', ['id' => $admin->id]) }}">List of Formations</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('listofformations', ['id' => $admin->id]) }}">List of All Formations</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
              <i class="icon-grid-2 menu-icon"></i>
              <span class="menu-title">Certifications</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="tables">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('listcertificats', ['id' => $admin->id]) }}">List of Certificats</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#error" aria-expanded="false" aria-controls="error">
              <i class="icon-ban menu-icon"></i>
              <span class="menu-title">Error pages</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="error">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('Eerror', ['id' => $admin->id]) }}"> 404 </a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('Error', ['id' => $admin->id]) }}"> 500 </a></li>
              </ul>
            </div>
          </li>
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-title mb-0">Formations List</p>
                            <br>
                            <div class="table-responsive">
                                <table class="table table-striped table-borderless">
                                    <thead>
                                        <tr>
                                            <th>Formation Name</th>
                                            <th>Description</th>
                                            <th>Picture</th>
                                            <th>Trainer</th>
                                            <th>Speciality</th>
                                            <th>Status</th>
                                        </tr>  
                                    </thead>
                                    <tbody>
                                        @foreach($formations as $formation)
                                        <tr>
                                            <td>{{ $formation->title }}</td>
                                            <td>{{ $formation->description }}</td>
                                            <td>
                                                <div class="img-container">
                                                    <img src="{{ asset($formation->picture) }}" alt="Formation Picture" class="small-img">
                                                </div>
                                            </td>
                                            <td>{{ $formation->formateur->nom }} {{ $formation->formateur->prenom }}</td>
                                            <td>{{ $formation->formateur->specialité }}</td>
                                          <td>
                                            @if($formation->statusF == 1)
                                               Active
                                            @endif
                                        </td>                    
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- View Course Modal -->
        <div class="modal fade" id="viewCourseModal" tabindex="-1" role="dialog" aria-labelledby="viewCourseModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewCourseModalLabel">View Course</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="viewChapitreModalForm">
                            <input type="hidden" id="viewId" name="viewId">
                            <div class="form-group">
                                <label for="viewchapitre">Chapitre</label>
                                <input type="text" class="form-control" id="viewchapitre" name="viewchapitre">
                            </div>
                            <div class="form-group">
                                <label for="viewContenu">Contenu</label>
                                <input type="text" class="form-control" id="viewContenu" name="viewContenu">
                            </div>
                            <div class="form-group">
                                <label for="viewImage">Photo</label>
                                <input type="text" class="form-control" id="viewImage" name="viewImage">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- jQuery and Bootstrap scripts -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://maxcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
        <!-- JavaScript to handle modal popup -->
        <script>
            function openViewCModal(courseId) {
    $.ajax({
        url: '/viewCourse/' + courseId,
        type: 'GET',
        success: function (data) {
            // Populate the modal with course data
            const chapitres = data.chapitres; // Array of chapitres
            if (chapitres.length > 0) {
                const chapitre = chapitres[0]; // Assuming you want the first chapitre
                $('#viewChapitreModalForm #viewId').val(chapitre.id);
                $('#viewChapitreModalForm #viewchapitre').val(chapitre.chapitre);
                $('#viewChapitreModalForm #viewContenu').val(chapitre.contenu);
                $('#viewChapitreModalForm #viewImage').val(chapitre.image);

                // Show the modal
                $('#viewCourseModal').modal('show');
            } else {
                // Handle case when no chapitre is found
                console.log('No chapitre found for this course.');
            }
        }
    });
}

        </script>
    </div>
    
    
    
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="{{asset('vendors/backend/js/vendor.bundle.base.js')}}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="{{asset('vendors/backend/chart.js/Chart.min.js')}}"></script>
  <script src="{{asset('vendors/backend/datatables.net/jquery.dataTables.js')}}"></script>
  <script src="{{asset('vendors/backend/datatables.net-bs4/dataTables.bootstrap4.js')}}"></script>
  <script src="{{asset('assets/backend/js/dataTables.select.min.js')}}"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="{{asset('assets/backend/js/off-canvas.js')}}"></script>
  <script src="{{asset('assets/backend/js/hoverable-collapse.js')}}"></script>
  <script src="{{asset('assets/backend/js/template.js')}}"></script>
  <script src="{{asset('assets/backend/js/settings.js')}}"></script>
  <script src="{{asset('assets/backend/js/todolist.js')}}"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="{{asset('assets/backend/js/dashboard.js')}}"></script>
  <script src="{{asset('assets/backend/js/Chart.roundedBarCharts.js')}}"></script>
  <!-- End custom js for this page-->
</body>

</html>

