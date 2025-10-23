<?php
require_once 'data.php';
require_once 'functions.php';

$navigation[0]['active'] = true;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title><?php echo $site_data['site_name']; ?></title>

  <!-- CSS -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker.css">
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body>

  <div class="hero_area">
    <?php renderHeader($site_data, $navigation); ?>
    <?php renderSlider($slider_data); ?>
  </div>
  <section class="book_section layout_padding">
    <div class="container">
      <div class="row">
        <div class="col">
          <form action="appointment.php" method="post" novalidate>
          <h4>BOOK <span>APPOINTMENT</span></h4>
          <div class="form-row">
            <div class="form-group col-lg-4">
              <label for="inputPatientName">Patient Name</label>
              <input type="text" class="form-control" id="inputPatientName" name="patient_name" required>
            </div>
            <div class="form-group col-lg-4">
              <label for="inputDoctorName">Doctors Name</label>
              <select class="form-control wide" id="inputDoctorName" name="doctor_name" required>
                <option >Denzel Washington</option>
                <option >Leo messi</option>
                <option >Tamuna</option>
              </select>
            </div>
            <div class="form-group col-lg-4">
              <label for="inputDepartmentName">Departments Name</label>
              <select class="form-control wide" id="inputDepartmentName" name="department_name" required>
                <option >fc barcelona</option>
                <option >hollywood</option>
                <option >gldani</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-lg-4">
              <label for="inputPhone">Phone Number</label>
              <input type="tel" class="form-control" id="inputPhone" name="phone" placeholder="XXXXXXXXXX" required>
            </div>
            <div class="form-group col-lg-4">
              <label for="inputSymptoms">Symptoms</label>
              <input type="text" class="form-control" id="inputSymptoms" name="symptoms" required>
            </div>
            <div class="form-group col-lg-4">
              <label for="inputDate">Choose Date</label>
              <div class="input-group date" id="inputDate" data-date-format="mm-dd-yyyy">
                <input type="text" class="form-control" name="date" readonly required>
                <span class="input-group-addon date_icon">
                  <i class="fa fa-calendar" aria-hidden="true"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="btn-box">
            <button type="submit" class="btn">Submit Now</button>
          </div>
        </form>
        </div>
      </div>
    </div>
  </section>

  <?php renderAboutSection($about_content); ?>
  <?php renderTreatments($treatments); ?>
  <?php renderDoctors($doctors, $social_links); ?>
  <?php renderTestimonials($testimonials); ?>
  <?php renderContactForm(); ?>
  <?php renderInfoSection($site_data, $navigation, $social_links, $latest_posts, $news); ?>
  <?php renderFooter($site_data); ?>
  
  <!-- JavaScript -->
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
  <script src="js/custom.js"></script>
</body>
</html>