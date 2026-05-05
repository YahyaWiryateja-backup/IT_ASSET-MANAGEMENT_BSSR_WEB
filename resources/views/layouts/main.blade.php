<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../assets/img/logo-small-copy.png">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Progress Monitoring</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
 
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" />
    <link href="../assets/css/paper-dashboard.css?v=2.0.1" rel="stylesheet" />
    <link href="../assets/demo/demo.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
   
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .modal-dialog {
            margin: 1.75rem auto;
        }
       
        #insertModal .modal-dialog,
        #insertModal2 .modal-dialog {
            max-width: 30%;
        }
        
        #viewModal .modal-dialog {
            max-width: 80%;
        }

        .modal-content {
            overflow: hidden; 
        }

        .modal-body {
            max-height: calc(100vh - 200px); 
            overflow-y: auto; 
        }

        .table-responsive {
            overflow-x: auto; 
        }

        .table {
            width: 100%; 
            margin-bottom: 0;
        }

       
        .form-group {
            margin-bottom: 1rem; 
        }

    </style>
</head>

<body class="">
  <div class="wrapper ">
    <div class="sidebar" data-color="blue" data-active="danger" >
      <div class="logo">
        <a class="simple-text logo-mini">
          <div class="logo-image-small">
            <img src="../assets/img/logo-small-copy.png">
          </div>
          <!-- <p>CT</p> -->
        </a>
        <a href="http://www.bssr.co.id/index.php" class="simple-text logo-normal">
          BSSR
        </a>
      </div>
      <div class="sidebar-wrapper">
        <ul class="nav">
          <li>
            <a href="{{route('home')}}">
              <i class="nc-icon nc-bank"></i>
              <p>Dashboard</p>
            </a>
          </li>
          @auth
            @if (auth()->user()->role === 'admin')
              <li>
                <a href="{{ route('usermanagement.index') }}">
                  <i class="nc-icon nc-badge"></i>
                  <p>User</p>
                </a> 
              </li>
            @endif
          @endauth
          <li>
            <a href="{{ route('asset.index') }}">
              <i class="nc-icon nc-vector"></i>
              <p>Asset</p>
            </a> 
          </li>
          <li>
            <a href="{{ route('storage.index')}}">
              <i class="nc-icon nc-tile-56"></i>
              <p>Storage</p>
            </a>
          </li>
          <ul class="navbar-nav flex-fill w-100 mb-2">
            <li class="nav-item dropdown">
              <a href="#dashboard" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                <i class="nc-icon nc-layout-11"></i>
                <span class="ml-3 item-text">Network</span><span class="sr-only">(current)</span>
              </a>
              <ul class="collapse" id="dashboard">
                <li class="nav-item">
                  <a class="nav-link pl-3" href="{{ route('isp.index') }}">
                    <i class="nc-icon nc-support-17"></i>
                    <span class="ml-1 item-text">ISP</span>
                  </a>
                  <a class="nav-link pl-3" href="{{ route('local.index') }}">
                    <i class="nc-icon nc-support-17"></i>
                    <span class="ml-1 item-text">Local</span>
                  </a>
                  <a class="nav-link pl-3" href="{{ route('cctv.index') }}">
                    <i class="nc-icon nc-support-17"></i>
                    <span class="ml-1 item-text">CCTV</span>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
          @auth
            @if (auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
              <ul class="navbar-nav flex-fill w-100 mb-2">
                <li class="nav-item dropdown">
                  <a href="#dashboard2" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                    <i class="nc-icon nc-single-copy-04"></i>
                    <span class="ml-3 item-text">Daily Check</span><span class="sr-only">(current)</span>
                  </a>
                  <ul class="collapse" id="dashboard2">
                    <li class="nav-item">
                      <a class="nav-link pl-3" href="{{ route('checklog.index') }}">
                        <i class="nc-icon nc-single-copy-04"></i>
                        <span class="ml-1 item-text">Check Log</span>
                      </a>
                      <a class="nav-link pl-3" href="{{ route('dailycheck.index') }}">
                        <i class="nc-icon nc-single-copy-04"></i>
                        <span class="ml-1 item-text">Server</span>
                      </a>
                      <a class="nav-link pl-3" href="{{ route('dailycheck2.index') }}">
                        <i class="nc-icon nc-single-copy-04"></i>
                        <span class="ml-1 item-text">Maintenance</span>
                      </a>
            
                    </li>
                  </ul>
                </li>
              </ul>
            @endif
          @endauth
        </ul>
      </div>
    </div>
    <div class="main-panel">
      <nav class="navbar navbar-expand-lg navbar-absolute fixed-top navbar-transparent">
        <div class="container-fluid">
          <div class="navbar-wrapper">
            <div class="navbar-toggle">
              <button type="button" class="navbar-toggler">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </button>
            </div>
            <a class="navbar-brand">Progress Report</a>
          </div>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-end" id="navigation">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        <i class="nc-icon nc-settings-gear-65"></i>
                        <p>
                            <span class="d-lg-none d-md-block">{{ Auth::user()->name }}</span>
                        </p>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </li>
            </ul>
        </div>
      </nav>
      @yield('content')
    </div>
  </div>
  <script src="../assets/js/core/jquery.min.js"></script>
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/bootstrap-notify.js"></script>  
  <script src="../assets/demo/demo.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
  <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  @stack('scripts')
</body>
</html>

