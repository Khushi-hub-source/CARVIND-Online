<?php 
$page_css = "CarComparison.css";
include ('include/header.php');
?>

<!-- Meta viewport for mobile responsiveness -->

<div class="container-fluid p-0">
	<img src="Image/compare.webp" class="img-fluid w-100" alt="Banner">
</div>
<div class="container my-5">
  <h3 class="text-center fw-bold mb-4">Select Cars To Compare</h3>
  <div class="row text-center justify-content-center g-3">

    <!-- First Car -->
    <div class="col-md-3">
      <h6>Select First Car</h6>
      <div class="compare-box">
        <button class="btn btn-outline-dark w-100">Add <i class="bi bi-plus-circle"></i></button>
      </div>
    </div>

    <!-- Second Car -->
    <div class="col-md-3">
      <h6>Select Second Car</h6>
      <div class="compare-box">
        <button class="btn btn-outline-dark w-100">Add <i class="bi bi-plus-circle"></i></button>
      </div>
    </div>

    <!-- Third Car -->
    <div class="col-md-3">
      <h6>Select Third Car</h6>
      <div class="compare-box">
        <button class="btn btn-outline-dark w-100">Add <i class="bi bi-plus-circle"></i></button>
      </div>
    </div>
    <!-- Fourth Car -->
    <div class="col-md-3">
      <h6>Select Fourth Car</h6>
      <div class="compare-box">
        <button class="btn btn-outline-dark w-100">Add <i class="bi bi-plus-circle"></i></button>
      </div>
    </div>
  </div>

  <!-- Compare Button -->
  <div class="text-center mt-4">
    <button class="btn btn-dark compare-btn">Compare <span>&#187;&#187;</span></button>
  </div>

  <h5 class="text-center mt-4">Compare & Find The Perfect Car For You</h5>
</div>


    <div class="container-fluid">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="compare-card">
                    <div class="compare-section">
                        <div class="card-box">
                            <img src="Image/69a0f70f-3976-40b7-b573-0963b53fe317.webp" alt="card1">

                            <p class=" fw-semibold mt-4 "> Changan </p>
                            <small class="text-muted">Eado Plus</small>
                        </div>
                    
                    <span class="vs-text"> VS</span>
                
                    
                        <div class="card-box">
                            <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="card1">

                            <p class=" fw-semibold mt-4"> GEELY </p>
                            <small class="text-muted">EMGRAND</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="compare-card">
                    <div class="compare-section">
                        <div class="card-box">
                            <img src="Image/027970c1-266e-46a9-89a9-8338f384bc44.webp" alt="card1">

                            <p class=" fw-semibold mt-4"> Changan </p>
                            <small class="text-muted">CS85</small>
                        </div>
                    
                    <span class="vs-text"> VS</span>
                
                    
                        <div class="card-box">
                            <img src="Image/9c42c3d3-9169-4777-a251-30bad4e30c69.webp" alt="card1">

                            <p class=" fw-semibold mt-4"> GELLY </p>
                            <small class="text-muted">Tugella</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="compare-card">
                    <div class="compare-section">
                        <div class="card-box">
                            <img src="Image/23a2b382-faf8-4e96-9760-418240240c9e.webp" alt="card1">

                            <p class=" fw-semibold mt-4"> NISSAN </p>
                            <small class="text-muted">New Sunny</small>
                        </div>
                    
                    <span class="vs-text"> VS</span>
                
                    
                        <div class="card-box">
                            <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="card1">

                            <p class=" fw-semibold mt-4">TOYOTA </p>
                            <small class="text-muted">Yaris</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="compare-card">
                    <div class="compare-section">
                        <div class="card-box">
                            <img src="Image/d6b57899-7012-480b-b601-8ef6c5e99319.webp" alt="card1">

                            <p class=" fw-semibold mt-4"> NISSAN </p>
                            <small class="text-muted">X-Trail</small>
                        </div>
                    
                    <span class="vs-text"> VS</span>
                
                    
                        <div class="card-box">
                            <img src="Image/5ba88b4a-2390-4b40-a023-9986e852bda4.webp" alt="card1">

                            <p class=" fw-semibold mt-4"> HYUNDAI </p>
                            <small class="text-muted">Tucson</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ('include/footer.php')?>