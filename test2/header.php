<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Dashboard - Admin Panel</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="/majorproject/assets/img/favicon.png" rel="icon">
  <link href="/majorproject/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  <link href="/majorproject/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/majorproject/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/majorproject/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="/majorproject/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="/majorproject/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="/majorproject/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="/majorproject/assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <link href="/majorproject/assets/css/style.css" rel="stylesheet">
</head>
<body>
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="/majorproject/assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">Admin Panel</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="/majorproject/assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">Admin</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>
  </header>
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link" href="/majorproject/index.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/majorproject/Admin/admin_index.php">
          <i class="bi bi-person"></i>
          <span>Admin Management</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/majorproject/User/index.php">
          <i class="bi bi-people"></i>
          <span>User Management</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/majorproject/car/index.php">
          <i class="bi bi-car-front"></i>
          <span>Car Management</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/majorproject/order/index.php">
          <i class="bi bi-cart"></i>
          <span>Order Management</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/majorproject/banner/index.php">
          <i class="bi bi-image"></i>
          <span>Banner Management</span>
        </a>
      </li>
    </ul>
  </aside>