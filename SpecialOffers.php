<?php 
$page_css = "specialoffers.css";
include ('include/header.php');
?>

 <div class="container">

<!-- Breadcrumb Section -->
<nav aria-label="breadcrumb" class="mt-3 ms-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="index.php" class="text-decoration-none text-dark">Home</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Special Offers</li>
  </ol>
</nav>
 <div class="d-flex justify-content-between align-items-center mb-3 ms-3">
          <h5>All Cars - 16 Cars</h5>
          <button class="btn btn-outline-dark btn-sm">Sort</button>
        </div>
        <hr>
</div>
  <div class="container py-4 px-5">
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
    <!-- Right Cars Section -->
    <div class="col-md-9">
      
       

        <!-- Cars Grid -->
        <div class="row g-3 align-items-center">
          <!-- Repeat this card 16 times -->
          <!-- Example Car Card -->
          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/008bda5c-16f7-48be-a7a0-7a8cbc86a5c6.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">OMODA C5 Comfort 2025</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>

          <!-- Duplicate the same card for total 16 cars -->
          <!-- You can change car name/image if you want -->
          <!-- Example: -->
          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/396f180a-c900-412d-87b5-239bc11ce7fd.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">OMODA C5 Comfort 2025</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>
<div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/0e14b996-4e99-4955-973b-02f3f0869827.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">FORD Taurus Ambiente Hybrid 2025</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>

<div class="row g-3">
         
          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">Ford Territory Trend 2025</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/396f180a-c900-412d-87b5-239bc11ce7fd.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">Hyundai Grand Creta Comfort 2025</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>
<div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">Hyundai Accent Fleet 2024</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>
<div class="row g-3">
         
          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              
              <img src="Image/3861fb49-3946-4640-be7c-10e211c2d862.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">INFINITY QX50 Luxe AWD 2023</h6>
                <p class="text-muted mb-0">#133.699.00</p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
            
              <img src="Image/3f12d2e7-6f16-45ac-ade8-20f14ac75f9a.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">Hyundai Accent Smart 2025</h6>
                <p class="text-muted mb-0">#65,780.00</p>
              </div>
            </div>
          </div>
<div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/1f11c57d-f507-43b1-b968-db5f1bd86c0f (1).webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">Changan Eado Plus Smart 2025</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>

<div class="row g-3">
         
          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              
              <img src="Image/15f1c374-6cec-4f6a-b490-73cb604ad24e.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">GEELY AMGRAND GF Automatic 2024</h6>
                <p class="text-muted mb-0">#51,899.50</p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/c784f317-15eb-42a7-bec7-49204fd4550a (1).webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">GEELY Coolray Full Option GF+ 2024</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>
<div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              
              <img src="Image/34a70013-8571-4cba-9912-0eba89739c2d (1).webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">GEELY Coolray Full Option GF+ 2024</h6>
                <p class="text-muted mb-0">#70,150.00</p>
              </div>
            </div>
          </div>

<div class="row g-3">
         
          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              
              <img src="Image/ad97802e-64e2-4e81-b85c-7540a5cb309d (1).webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">RENAULT Megane Full Option 2023</h6>
                <p class="text-muted mb-0">#66,999.00</p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              
              <img src="Image/a10ce7e7-1973-4e38-8f39-989e62ea7272.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">RENAULT Duster PE 4*2 2024</h6>
                <p class="text-muted mb-0">#48,300.00</p>
              </div>
            </div>
          </div>
<div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              <span class="sold-badge">Sold</span>
              <img src="Image/686df075-dc6a-49d4-8f86-8d54397bfdba.webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">Changan Alsvin Basic 2024</h6>
                <p class="text-muted mb-0">Currently Unavailable</p>
              </div>
            </div>
          </div>

<div class="row g-3">
         
          <div class="col-md-4 col-sm-6">
            <div class="card position-relative">
              
              <img src="Image/d44a9f57-b681-4f03-ac3f-fb89cb29d0e0 (1).webp" class="card-img-top" alt="Car Image">
              <div class="card-body text-start">
                <h6 class="card-title mb-1">GEELY Togella GF Full 2023</h6>
                <p class="text-muted mb-0">#78,499.00</p>
              </div>
            </div>
          </div>

          </div>
          <!-- (Repeat same structure total 16 times) -->
          <!-- To fill all 16 -->
          <!-- You can just copy-paste these 2 cards 8 times more -->
          <!-- Bootstrap will auto arrange them in grid -->
        </div>
      </div>
    </div>
  </div>
</div>
</div>
</div>
</div>

<?php include ('include/footer.php')?>

                