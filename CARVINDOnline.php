<?php 
$page_css = "CARVINDOnline.css";
include ('include/header.php');
?>
<!-- Breadcrumb Section -->
<nav aria-label="breadcrumb" class="mt-3 ms-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="index.php" class="text-decoration-none text-dark">Home</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">CARVINDOnline</li>
  </ol>
</nav>

<body>


  <div class="container-fluid py-4">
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
              <div class="icon-btn"><img src ="Image/diesel_icon.webp"><h6 style="color: rgb(0, 0, 0); font-size: 9px; font-weight: 400; padding: 4px 0px;">Petrol</h6></div></div>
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

      <!-- Right Car Listing (inside big card) -->
    <div class="col-md-9">
      <div class="main-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold">All Cars - 500 Cars</h5>
          <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-funnel"></i> Sort</button>
        </div>

        <div class="row g-3" id="car-list"></div>
      </div>
    </div>
  </div>
</div>

<script>
  // 100 dummy car data generate karne ke liye JS loop
  const carList = document.getElementById("car-list");
  for (let i = 1; i <= 100; i++) {
    const card = `
      <div class="col-md-4">
        <div class="car-card">
          <img src="Image/defaultSideList (1).webp" class="car-logo" alt="Car">
          <div class="p-3">
            <h6 class="fw-semibold mb-1">TOYOTA Fortuner ${i}</h6>
            <p class="small mb-1 text-muted">Riyadh | 2025 Abdullatif Jameel</p>
            <p class="fw-bold mb-1">₹${(120000 + i * 1000).toLocaleString()}</p>
            <p class="small text-muted mb-0">ad#${900000 + i}</p>
          </div>
        </div>
      </div>
    `;
    carList.innerHTML += card;
  }
</script>

<?php include ('include/footer.php')?>
