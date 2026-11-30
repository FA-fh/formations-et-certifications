<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Academix Admin | Participants List</title>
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
                  <p class="card-title mb-0">Participants List</p>
                  <br>
                  <div class="table-responsive">
                    <table class="table table-striped table-borderless">
                      <thead>
                        <tr>
                          <th>First Name</th>
                          <th>Last Name</th>
                          <th>Gmail</th>
                          <th>Username</th>
                          <th>Country</th>
                          <th>Date of Birth</th>
                          <th colspan="2">Action</th>
                        </tr>  
                      </thead>
                      <tbody>
                        @foreach($participants as $participant)
                        <tr>
                            <td>{{ $participant->nom }}</td>
                            <td>{{ $participant->prenom }}</td>
                            <td>{{ $participant->email }}</td>
                            <td>{{ $participant->username }}</td>
                            <td>{{ $participant->pays }}</td>
                            <td>{{ $participant->datenaissance }}</td>

                            <td class="font-weight-medium">
                              <button class="editBtn" onclick="openEditModal('{{ $participant->id }}','{{ $participant->nom }}', '{{ $participant->prenom }}', '{{ $participant->datenaissance }}', '{{ $participant->pays }}', '{{ $participant->email }}', '{{ $participant->username }}')">
                                <svg height="1em" viewBox="0 0 512 512">
                                  <path
                                    d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"
                                  ></path>
                                </svg>
                              </button>
                            </td>
                            
                            {{-- <td class="font-weight-medium"><a href="{{ url('/editP/'.$participant->id) }}"><button class="editBtn">
                              <svg height="1em" viewBox="0 0 512 512">
                                <path
                                  d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"
                                ></path>
                              </svg>
                            </button></a>
                            </td> --}}
                            <td class="font-weight-medium">
                              <form action="{{ route('deleteParticipant', ['id' => $participant->id]) }}" method="post">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="bin-button">
                                    <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 39 7"
                                    class="bin-top"
                                  >
                                    <line stroke-width="4" stroke="white" y2="5" x2="39" y1="5"></line>
                                    <line
                                      stroke-width="3"
                                      stroke="white"
                                      y2="1.5"
                                      x2="26.0357"
                                      y1="1.5"
                                      x1="12"
                                    ></line>
                                  </svg>
                                  <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 33 39"
                                    class="bin-bottom">
                                    <mask fill="white" id="path-1-inside-1_8_19">
                                      <path
                                        d="M0 0H33V35C33 37.2091 31.2091 39 29 39H4C1.79086 39 0 37.2091 0 35V0Z"></path>
                                    </mask>
                                    <path
                                      mask="url(#path-1-inside-1_8_19)"
                                      fill="white"
                                      d="M0 0H33H0ZM37 35C37 39.4183 33.4183 43 29 43H4C-0.418278 43 -4 39.4183 -4 35H4H29H37ZM4 43C-0.418278 43 -4 39.4183 -4 35V0H4V35V43ZM37 0V35C37 39.4183 33.4183 43 29 43V35V0H37Z"></path>
                                    <path stroke-width="4" stroke="white" d="M12 6L12 29"></path>
                                    <path stroke-width="4" stroke="white" d="M21 6V29"></path>
                                  </svg>
                                  <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 89 80"
                                    class="garbage">
                                    <path
                                      fill="white"
                                      d="M20.5 10.5L37.5 15.5L42.5 11.5L51.5 12.5L68.75 0L72 11.5L79.5 12.5H88.5L87 22L68.75 31.5L75.5066 25L86 26L87 35.5L77.5 48L70.5 49.5L80 50L77.5 71.5L63.5 58.5L53.5 68.5L65.5 70.5L45.5 73L35.5 79.5L28 67L16 63L12 51.5L0 48L16 25L22.5 17L20.5 10.5Z"></path>
                                  </svg>
                                  </button>
                              </form>
                          </td>
                            {{-- <td class="font-weight-medium"><a href="{{ url('/deleteP/'.$participant->id) }}"><button class="bin-button">
                              svg
                            </button></a>
                            </td> --}}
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
        <!-- Edit Participant Modal -->
        <div class="modal fade" id="editParticipantModal" tabindex="-1" role="dialog" aria-labelledby="editParticipantModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="editParticipantModalLabel">Edit Participant</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button>
                  </div>
                  <div class="modal-body">
                      <form id="editParticipantForm">
                          <input type="hidden" id="editId" name="editId">
                          <div class="form-group">
                              <label for="editNom">First Name</label>
                              <input type="text" class="form-control" id="editNom" name="editNom">
                          </div>
                          <div class="form-group">
                              <label for="editPrenom">Last Name</label>
                              <input type="text" class="form-control" id="editPrenom" name="editPrenom">
                          </div>
                          <div class="form-group">
                              <label for="editDatenaissance">Date of Birth</label>
                              <input type="date" class="form-control" id="editDatenaissance" name="editDatenaissance">
                          </div>
                          <div class="form-group">
                              <label for="editPays">Country</label>
                              <input type="text" class="form-control" id="editPays" name="editPays">
                          </div>
                          <div class="form-group">
                              <label for="editEmail">Gmail</label>
                              <input type="email" class="form-control" id="editEmail" name="editEmail">
                          </div>
                          <div class="form-group">
                              <label for="editUsername">Username</label>
                              <input type="text" class="form-control" id="editUsername" name="editUsername">
                          </div>
                      </form>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      <button type="button" class="btn btn-primary" onclick="updateParticipant()">Save changes</button>
                  </div>
              </div>
          </div>
      </div>
      
        <script>
          function openEditModal(id, nom, prenom, datenaissance, pays, email, username) {
            $('#editId').val(id);
            $('#editNom').val(nom);
            $('#editPrenom').val(prenom);
            $('#editDatenaissance').val(datenaissance);
            $('#editPays').val(pays);
            $('#editEmail').val(email);
            $('#editUsername').val(username);

            $('#editParticipantModal').modal('show');
          }


          function updateParticipant() {
            // Use AJAX to send the form data to the server for updating
            $.ajax({
              url: '/updateParticipant', // Your update route
              type: 'POST',
              data: $('#editParticipantForm').serialize(),
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              success: function(response) {
                  // Handle success response
                  // Close the modal
                  $('#editParticipantModal').modal('hide');
                  location.reload(); // Reload the page to see the updated data
                },
                error: function(xhr) {
                  // Handle error response
                  console.error(xhr);
                }
            });
          }

        </script>
        
         

          
          
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2024 | <a href="/" target="_blank">ACADEMIX</a> All rights reserved.</span>
          </div>
        </footer>
          <!-- partial -->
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

