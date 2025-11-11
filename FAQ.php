<?php 
$page_css = "FAQ.css";
include ('include/header.php');
?>

<body>

  <!-- ===== HEADER (with curved bottom downward) ===== -->
  <section class="faq-header">
    <h1>FAQ</h1>
    <p>How Can We Help You?</p>

    <!-- Nav Tabs -->
    <div class="faq-tabs">
      <ul class="nav nav-tabs justify-content-center mb-4" id="faqTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
         All
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="about-tab" data-bs-toggle="tab" data-bs-target="#about" type="button" role="tab">
          About CARVIND
        </button>
         </li>
         <li class="nav-item" role="presentation">
        <button class="nav-link" id="buy-tab" data-bs-toggle="tab" data-bs-target="#buy" type="button" role="tab">
          Buy From CARVIND
        </button>
         </li>
         <li class="nav-item" role="presentation">
        <button class="nav-link" id="finance-tab" data-bs-toggle="tab" data-bs-target="#finance" type="button" role="tab">
         Finance
        </button>
         </li>
         <li class="nav-item" role="presentation">
        <button class="nav-link" id="insurance-tab" data-bs-toggle="tab" data-bs-target="#insurance" type="button" role="tab">
         Insurance
        </button>
         </li>
         <li class="nav-item" role="presentation">
        <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab">
          Shipping & Delivery
        </button>
         </li>
         <li class="nav-item" role="presentation">
        <button class="nav-link" id="loyalty-tab" data-bs-toggle="tab" data-bs-target="#loyalty" type="button" role="tab">
         Loyalty Points
        </button>
         </li>
         <li class="nav-item" role="presentation">
        <button class="nav-link" id="referral-tab" data-bs-toggle="tab" data-bs-target="#referral" type="button" role="tab">
        Referral Points
        </button>
         </li>
        
      </ul>
    </div>
  </section>

  <!-- ===== ACCORDION ===== -->
  <div class="faq-section">
  
    <!-- All Tab -->
    <div class="tab-pane fade show active" id="all" role="tabpanel">
      <div class="accordion" id="accordionAll">
        <div class="accordion-item">
          <h2 class="accordion-header" id="allHeading1">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#allCollapse1" aria-expanded="false">
              What is Carvind?
            </button>
          </h2>
          <div id="allCollapse1" class="accordion-collapse collapse" data-bs-parent="#accordionAll">
            <div class="accordion-body">
              CARVIND® application and website is a registered trademark owned by Car App Company...
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="allHeading2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#allCollapse2" aria-expanded="false">
              What we offer?
            </button>
            <div id="allCollapse2" class="accordion-collapse collapse" data-bs-parent="#accordionAll">
              <div class="accordion-body">
                CARVIND® application specializes in selling new cars and related services...
              </div>
            </div>
          </h2>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="allHeading3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#allCollapse3" aria-expanded="false">
              What are the daily offers?
            </button>
            <div id="allCollapse3" class="accordion-collapse collapse" data-bs-parent="#accordionAll">
              <div class="accordion-body">
                CARVIND® team provides daily offers of added value to our customers...
              </div>
            </div>
          </h2>
        </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include ('include/footer.php')?>