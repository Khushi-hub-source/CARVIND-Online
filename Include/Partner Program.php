<?php 
$page_css = "Partner Program.css";
include ('include/header.php');
?>

<!-- Meta viewport for mobile responsiveness -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="partner-section py-5">
  <div class="container">
    <div class="card w-100" style="min-height: 600px;">
      <div class="card-body p-3">
    <form>
        <h2 class="mb-4">Carvind Partner Program</h2>
        <p class="text-muted mb-4">Hi, if you have a business related to the automobile industry in Saudi Arabia, then you are at the right place. You are more than welcome...</p>

        <div class="mb-4">
            <label class="form-label d-block">I want to *</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="partnerOption" id="becomePartner" value="become">
                <label class="form-check-label" for="becomePartner">Become A Partner</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="partnerOption" id="suggestPartner" value="suggest">
                <label class="form-check-label" for="suggestPartner">Suggest A Partner</label>
            </div>
        </div>
        <div class="row g-3 mb-3">
            
            <div class="col-md-3">
                <label for="businessType" class="form-label">Business Type*</label>
                <input type="text" class="form-control" id="businessType" placeholder="Enter Here">
            </div>

            <div class="col-md-3">
                <label for="firstName" class="form-label">First Name*</label>
                <input type="text" class="form-control" id="firstName" placeholder="Enter Here">
            </div>

            <div class="col-md-3">
                <label for="lastName" class="form-label">Last Name*</label>
                <input type="text" class="form-control" id="lastName" placeholder="Enter Here">
            </div>
            
            <div class="col-md-3">
                <label for="mobileNumber" class="form-label">Mobile Number*</label>
                <input type="tel" class="form-control" id="mobileNumber" placeholder="Enter Here">
            </div>

        </div>

        <div class="row g-3 mb-3">
            
            <div class="col-md-4">
                <label for="emailAddress" class="form-label">Email Address*</label>
                <input type="email" class="form-control" id="emailAddress" placeholder="Enter Here">
            </div>

            <div class="col-md-4">
                <label for="city" class="form-label">City*</label>
                <input type="text" class="form-control" id="city" placeholder="Enter Here">
            </div>

            <div class="col-md-4">
                <label for="companyName" class="form-label">Company Name*</label>
                <input type="text" class="form-control" id="companyName" placeholder="Enter Here">
            </div>

        </div>
        <div class="button-container">
        <button type="submit" class="submit-button">Submit</button>
    </div>
</div>

        </form>
</div>
</div>
<?php include ('include/footer.php')?>