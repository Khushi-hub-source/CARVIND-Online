<?php 
$page_css = "The Market.css";
include ('include/header.php');
?>
<!-- Breadcrumb Section -->
<nav aria-label="breadcrumb" class="mt-3 ms-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="index.php" class="text-decoration-none text-dark">Home</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">The Market</li>
  </ol>
</nav>

<div class="container-fluid mt-3">
  <div class="row g-3">

    <!-- Filter Toggle Button (visible only on mobile) -->
    <div class="col-12 d-md-none text-center mb-2">
      <button class="btn btn-outline-danger w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse" aria-expanded="false" aria-controls="filtersCollapse">
        <i class="fa-solid fa-filter"></i> Filters
      </button>
    </div>

    <body>

  <div class="container-fluid py-4 px-5">
    <div class="row g-4">

      <!-- Left Filter Panel -->
      <div class="col-lg-3 col-md-4">
        <div class="filter-panel">
          <h5>Filters</h5>
          <hr>
          <!-- Search -->
          <div class="filter-section">
            <label>Search By Brand Or Model</label>
            <div class="search-box">
              <input type="text" class="form-control" placeholder="Search For Car...">
            </div>
          </div>

          <!-- Body Type -->
          <div class="filter-section">
            <label>Body Type</label>
            <div class="row g-2">
              <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/Group_5260_1.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">Pickup</h6></div> </div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/Group_5263_2.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">Hatchback</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/Group_5258_3.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">Sedan</h6></div></div>
            </div>
            <div class="row mt-2 g-2">
               <div class=" col-4 col-md-4">
               <div class="icon-btn"><img src="Image/Group_5264_4.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">CUV</h6></div></div>
                <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/Group_5261_5.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">SUV</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/Group_5265_6.webp"><h6 style="color: rgb(0, 0, 0); font-size: 10.72px; font-weight: 500; padding: 4px 0px;">VAN</h6></div>
            </div>
          </div>
          </div>

          <!-- Brand -->
          <div class="filter-section">
            <label>Brand</label>
            <div class="row g-2">
              <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/brand_honda.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">HONDA</h6></div> </div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/brand_changan.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">CHANGAN</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/brand_peugeot.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">PEUGEOT</h6></div></div>
            </div>
            <div class="row g-2 mt-2">
               <div class=" col-4 col-md-4">
               <div class="icon-btn"><img src="Image/brand_baic.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">BAIC</h6></div></div>
                <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/brand_chery.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">CHERY PRO</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/brand_chevrolet.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">CHEVROLET</h6></div>
            </div>
          </div>
           <div class="row g-2 mt-2">
               <div class=" col-4 col-md-4">
               <div class="icon-btn"><img src="Image/brand_ford.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">FORD</h6></div></div>
                <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/brand_geely.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">GELLY</h6></div></div>
               <div class=" col-4 col-md-4">
              <div class="icon-btn"><img src="Image/brand_gmc.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">GMC</h6></div>
            </div>
          </div>
          </div>

          <!-- Model -->
          <div class="filter-section">
            <label>Model</label>
            <select class="form-select">
              <option>All Models</option>
              <option>Civic</option>
              <option>City</option>
              <option>BR-V</option>
            </select>
          </div>

          <!-- Year -->
          <div class="filter-section">
            <label>Year</label>
            <div class="d-flex gap-2">
              <select class="form-select">
                <option>From</option>
              </select>
              <select class="form-select">
                <option>To</option>
              </select>
            </div>
          </div>

          <!-- Fuel Type -->
          <div class="filter-section">
            <label>Fuel Type</label>
            <div class="row g-2 mt-2">
               <div class=" col-3 col-md-3">
              <div class="icon-btn"><img src ="Image/petrol_icon.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">Petrol</h6></div></div>
               <div class=" col-3 col-md-3">
              <div class="icon-btn"><img src ="Image/diesel_icon.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">Diesel</h6></div></div>
              <div class=" col-3 col-md-3">
              <div class="icon-btn"><img src ="Image/electric_icon.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">Electric</h6></div>
            </div>
            </div>
          </div>

          <!-- Price -->
          <div class="filter-section">
            <label>Price</label>
            <div class="price-labels">
              <span>₹25,000</span>
              <span>₹2,000,000+</span>
            </div>
            <input type="range" class="form-range" min="25000" max="2000000">
          </div>
        </div>
      </div>
    <!-- Right Side -->
    <div class="col-md-9">
      <div class="main-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4><strong>All cars – 1220 Cars</strong></h4>
          <button class="btn sort-btn"><i class="bi bi-funnel"></i> Sort</button>
        </div>

        <div class="row">
          <!-- Car 1 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/801dddde-c7b5-4348-b18d-3dbfa6dc1b85.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Fortuner 2024 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#865725 | 05 Sep 2025</small><br>
                <span class="badge-custom">Used</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">On Auction • 232 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 2 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/027970c1-266e-46a9-89a9-8338f384bc44.webp" alt="Car">
              <div class="car-details">
                              <h6>TOYOTA Fortuner 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#509690 | 19 Aug 2025</small><br>
                <span class="badge-custom">Used</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 3,200,000 • 24 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 3 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/34a70013-8571-4cba-9912-0eba89739c2d (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>

           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/801dddde-c7b5-4348-b18d-3dbfa6dc1b85.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/027970c1-266e-46a9-89a9-8338f384bc44.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/15f1c374-6cec-4f6a-b490-73cb604ad24e.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/1f11c57d-f507-43b1-b968-db5f1bd86c0f (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/1f11c57d-f507-43b1-b968-db5f1bd86c0f (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/ad97802e-64e2-4e81-b85c-7540a5cb309d (1).webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/ad97802e-64e2-4e81-b85c-7540a5cb309d (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/ad97802e-64e2-4e81-b85c-7540a5cb309d (1).webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/ad97802e-64e2-4e81-b85c-7540a5cb309d (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/5ba88b4a-2390-4b40-a023-9986e852bda4.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/ad97802e-64e2-4e81-b85c-7540a5cb309d (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/5ba88b4a-2390-4b40-a023-9986e852bda4.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/5ba88b4a-2390-4b40-a023-9986e852bda4.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/5ba88b4a-2390-4b40-a023-9986e852bda4.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/23a2b382-faf8-4e96-9760-418240240c9e.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/5ba88b4a-2390-4b40-a023-9986e852bda4.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/23a2b382-faf8-4e96-9760-418240240c9e.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/99f73b42-ebba-4a4b-885b-6b625fa3dbc0.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/15f1c374-6cec-4f6a-b490-73cb604ad24e.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/15f1c374-6cec-4f6a-b490-73cb604ad24e.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/1f11c57d-f507-43b1-b968-db5f1bd86c0f (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/1f11c57d-f507-43b1-b968-db5f1bd86c0f (1).webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/15f1c374-6cec-4f6a-b490-73cb604ad24e.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/1f11c57d-f507-43b1-b968-db5f1bd86c0f (1).webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
           <div class="col-md-6">
            <div class="car-item">
              <img src="Image/2a01d95a-053d-4c84-b438-269ea2a18d6c.webp" alt="Car">
              <div class="car-details">
                <h6>TOYOTA Yaris 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#228909 | 18 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 55,000 • 20 KM</p>
              </div>
            </div>
          </div>

          <!-- Car 4 -->
          <div class="col-md-6">
            <div class="car-item">
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" alt="Car">
              <div class="car-details">
                <h6>HYUNDAI i10 2025 <i class="bi bi-heart ms-2"></i></h6>
                <small>AD#603500 | 11 Aug 2025</small><br>
                <span class="badge-custom">New</span>
                <span class="badge-custom">Individual</span>
                <p class="mb-0">₹ 223,344 • 333 KM</p>
              </div>
            </div>
          </div>
        </div> <!-- Row End -->
      </div>
    </div>
  </div>
</div>

<?php include ('include/footer.php')?>

