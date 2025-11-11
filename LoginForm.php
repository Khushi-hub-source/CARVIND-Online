<?php 
$page_css = "LoginForm.css";
include ('include/header.php');
?>

<style>
  /* Background image full page */
body {
  background-image: url('Image/230b009cdf79456689d2c85afc0a6858158159bd.png');
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  background-color: black;
   height: 900px;
  width: 100%;
  font-family: 'Poppins', sans-serif;
}

/* Optional: dark overlay to make text visible */
.overlay {
  height: 100vh;
  width: 100%;
  background: rgba(0, 0, 0, 0.5);
  padding-right: 80px;
}

.login-box {
  margin-top:2px;
}

.input-group-text {
  background-color: #333;
  color: #fff;
  border: none;

}
.login-box h2{
  font-size: 50px;
}
.form-control {
  border: none;
  background-color: #222;
  color: white;
}

.form-control::placeholder {
  color: #aaa;
}

.btn-danger {
  background-color: #e53935;
  border: none;
}

.btn-danger:hover {
  background-color: #c62828;
}
</style>
<body>
  <div class="overlay d-flex align-items-center justify-content-end">
    <div class="login-box text-center text-light">
      <h2 class="mb-4">Login</h2>

      <div class="text-start mb-2">Mobile number</div>
      <div class="input-group mb-3">
        <span class="input-group-text">+966</span>
        <input type="text" class="form-control" placeholder="Enter Here">
      </div>

      <button class="btn btn-danger w-100 mb-3 rounded-pill">Login</button>

      <p>
        I am a new user, 
        <a href="#" class="text-warning text-decoration-none">Register</a>
      </p>
    </div>
  </div>
</body>

