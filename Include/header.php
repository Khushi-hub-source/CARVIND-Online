<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap CSS -->
  <link
  href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
  rel="stylesheet"
  integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
  crossorigin="anonymous"> <link rel="preconnect"
  href="https://fonts.googleapis.com"> <link rel="preconnect"
  href="https://fonts.googleapis.com"> <link rel="preconnect"
  href="https://fonts.gstatic.com" crossorigin> <link
  href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;500&display=swap"
  rel="stylesheet"> <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>
<link rel="stylesheet" type="text/css" href="css/common.css">
  <?php if(isset($page_css)) {
    echo '<link rel="stylesheet" href="css/'.$page_css.'">';
  }
  ?>
  <title></title> </head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top"> 
  <div class="container">
  <!-- Logo -->
  <a class="navbar-brand fw-bold text-danger" href="#">
  <img src="Image/logo (1).webp" alt="logo" width="100">
  </a>
  <!-- toggle button for mobile -->
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"> 
  <span class="navbar-toggler-icon"></span>
  </button> 
  <!-- Navbar Links -->
  <div class="collapse navbar-collapse" id="navbarNav">
  <ul class="navbar-nav mx-auto">
  <li class="nav-item"><a class="nav-link " href="index.php">Home</a></li>
  <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-black" href="#" id="navbarDropdown"
        role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Vehicles
    </a>
    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
        <li><a class="dropdown-item" href="CARVINDOnline.php">CARVIND Online</a></li>
        <hr class="dropdown-divider">
        <li><a class="dropdown-item" href="The Market.php">The Market</a></li>
    </ul>
</li>

  <li class="nav-item"><a class="nav-link " href="CarComparison.php">Car Comparison</a></li>
  <li class="nav-item"><a class="nav-link " href="Partner Program.php">Partner Program</a></li>
  <li class="nav-item"><a class="nav-link " href="SpecialOffers.php">Special Offers</a></li>
  <li class="nav-item"><a class="nav-link " href="#" data-bs-toggle="modal" data-bs-target="#financeModal">Finance Request</a></li>
  <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-black" href="#" id="navbarDropdown"
        role="button" data-bs-toggle="dropdown" aria-expanded="false">
        عربية 
    </a>
    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
        <li><a class="dropdown-item" href="#">English</a></li>
        <li><a class="dropdown-item" href="#">عربية </a></li>
    </ul>
</li>

<li class="nav-item"><a class="btn btn-danger ms-3 rounded-pill" href="."data-bs-toggle="modal" data-bs-target="#financeModal">Create Ad <i class="bi bi-router"></i></a></li>
        <li class="nav-item"><a class="btn btn-danger rounded-pill ms-3 " href="LoginForm.php">Login <i class="bi bi-arrow-bar-right"></i></a></li>
  </div>
  </div>
  </div>
  </nav>
  <div class="modal fade" id="financeModal" tabindex="-1" aria-labelledby="financeModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content position-relative ">

<button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
<div class="modal-body m-4"> 
  <h3 class="text-center"> You Need To Login </h3>
  <button type="button" class="btn-lg p-2 px-5 rounded-5 btn-ouline-danger mt-4" data-bs-dismiss="modal" style="width: 50%;">Cancel</button>
<!-- Continue opens a new page. Use href to avoid custom JS if you prefer. -->
<a href="LoginForm.php" class="btn-lg btn-danger p-2 px-5 rounded-5 text-decoration-none mt-4 " style="width: 50%;">Continue</a>
</div>

</div>
</div>
</div>  

  <!----------------------modal-login-dashbaord------------------------------>
  <div class="modal fade" id="exampleModal-7" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Dashboard Login</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <div class="text-center">
                <h5>WELCOME</h5>
                <img src="img/a.png">
                <p class="login">Log in to start gr

                 your investment now</p>
              </div>
              <div class="form">
                <div class="form-floating mb-3">
                  <input class="form-control style" id="floatingInput" placeholder="USERNAME/EMAIL">
                  <label for="floatingInput" class="labes">Username/Email</label>
                </div>
                <div class="form-floating">
                  <input class="form-control style" placeholder="Password">
                  <label class="labes">Password</label>
                </div>
                <div class="mb-3 mt-3 form-check">
                  <input type="checkbox" class="form-check-input" id="exampleCheck1">
                  <label class="form-check-label" for="exampleCheck1" style="color: #787E8C;font-size: 14px;">Keep me signed in</label>
                </div>
                <div class="mb-5 mt-5">
                <a href="dashboard.php ">
                  <button class="btn btn-sign-up">SIGN IN</button>
                </a></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>