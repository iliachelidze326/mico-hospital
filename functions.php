<?php
// ჰედერის გენერაცია
function renderHeader($site_data, $navigation) {
    ?>
    <header class="header_section">
      <div class="header_top">
        <div class="container">
          <div class="contact_nav">
            <a href="">
              <i class="fa fa-phone" aria-hidden="true"></i>
              <span>Call : <?php echo $site_data['phone']; ?></span>
            </a>
            <a href="">
              <i class="fa fa-envelope" aria-hidden="true"></i>
              <span>Email : <?php echo $site_data['email']; ?></span>
            </a>
            <a href="">
              <i class="fa fa-map-marker" aria-hidden="true"></i>
              <span><?php echo $site_data['location']; ?></span>
            </a>
          </div>
        </div>
      </div>
      <div class="header_bottom">
        <div class="container-fluid">
          <nav class="navbar navbar-expand-lg custom_nav-container">
            <a class="navbar-brand" href="index.php">
              <img src="images/logo.png" alt="">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
              <span class=""> </span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <div class="d-flex mr-auto flex-column flex-lg-row align-items-center">
                <ul class="navbar-nav">
                  <?php foreach($navigation as $nav): ?>
                  <li class="nav-item <?php echo $nav['active'] ? 'active' : ''; ?>">
                    <a class="nav-link" href="<?php echo $nav['url']; ?>">
                      <?php echo $nav['title']; ?>
                      <?php if($nav['active']): ?>
                      <span class="sr-only">(current)</span>
                      <?php endif; ?>
                    </a>
                  </li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="quote_btn-container">
                <a href=""><i class="fa fa-user" aria-hidden="true"></i><span>Login</span></a>
                <a href=""><i class="fa fa-user" aria-hidden="true"></i><span>Sign Up</span></a>
                <form class="form-inline">
                  <button class="btn my-2 my-sm-0 nav_search-btn" type="submit">
                    <i class="fa fa-search" aria-hidden="true"></i>
                  </button>
                </form>
              </div>
            </div>
          </nav>
        </div>
      </div>
    </header>
    <?php
}

// სლაიდერის გენერაცია
function renderSlider($slider_data) {
    ?>
    <section class="slider_section">
      <div class="dot_design">
        <img src="images/dots.png" alt="">
      </div>
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <?php for($i = 0; $i < $slider_data['slides_count']; $i++): ?>
          <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="detail-box">
                    <div class="play_btn">
                      <button><i class="fa fa-play" aria-hidden="true"></i></button>
                    </div>
                    <h1>
                      <?php echo $slider_data['title']; ?> <br>
                      <span><?php echo $slider_data['subtitle']; ?></span>
                    </h1>
                    <p><?php echo $slider_data['description']; ?></p>
                    <a href="<?php echo $slider_data['button_link']; ?>">
                      <?php echo $slider_data['button_text']; ?>
                    </a>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="img-box">
                    <img src="<?php echo $slider_data['image']; ?>" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php endfor; ?>
        </div>
        <div class="carousel_btn-box">
          <a class="carousel-control-prev" href="#customCarousel1" role="button" data-slide="prev">
            <img src="images/prev.png" alt="">
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#customCarousel1" role="button" data-slide="next">
            <img src="images/next.png" alt="">
            <span class="sr-only">Next</span>
          </a>
        </div>
      </div>
    </section>
    <?php
}


// About სექციის გენერაცია
function renderAboutSection($about_content) {
    ?>
    <section class="about_section">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="img-box">
              <img src="<?php echo $about_content['image']; ?>" alt="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="detail-box">
              <div class="heading_container">
                <h2><?php echo $about_content['title']; ?></h2>
              </div>
              <p><?php echo $about_content['description']; ?></p>
              <a href="<?php echo $about_content['read_more_link']; ?>">Read More</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php
}

// მკურნალობის სერვისები
function renderTreatments($treatments) {
    ?>
    <section class="treatment_section layout_padding">
      <div class="side_img">
        <img src="images/treatment-side-img.jpg" alt="">
      </div>
      <div class="container">
        <div class="heading_container heading_center">
          <h2>Hospital <span>Treatment</span></h2>
        </div>
        <div class="row">
          <?php foreach($treatments as $treatment): ?>
          <div class="col-md-6 col-lg-3">
            <div class="box">
              <div class="img-box">
                <img src="<?php echo $treatment['icon']; ?>" alt="">
              </div>
              <div class="detail-box">
                <h4><?php echo $treatment['title']; ?></h4>
                <p><?php echo $treatment['description']; ?></p>
                <a href="<?php echo $treatment['link']; ?>">Read More</a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

// ექიმების გუნდი
function renderDoctors($doctors, $social_links) {
    ?>
    <section class="team_section layout_padding">
      <div class="container">
        <div class="heading_container heading_center">
          <h2>Our <span>Doctors</span></h2>
        </div>
        <div class="carousel-wrap">
          <div class="owl-carousel team_carousel">
            <?php foreach($doctors as $doctor): ?>
            <div class="item">
              <div class="box">
                <div class="img-box">
                  <img src="<?php echo $doctor['image']; ?>" alt="" />
                </div>
                <div class="detail-box">
                  <h5><?php echo $doctor['name']; ?></h5>
                  <h6><?php echo $doctor['degree']; ?></h6>
                  <div class="social_box">
                    <?php foreach($social_links as $platform => $url): ?>
                    <a href="<?php echo $url; ?>">
                      <i class="fa fa-<?php echo $platform; ?>" aria-hidden="true"></i>
                    </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
    <?php
}

// მიმოხილვები (Testimonials)
function renderTestimonials($testimonials) {
    ?>
    <section class="client_section layout_padding">
      <div class="container">
        <div class="heading_container">
          <h2><span>Testimonial</span></h2>
        </div>
      </div>
      <div class="container px-0">
        <div id="customCarousel2" class="carousel carousel-fade" data-ride="carousel">
          <div class="carousel-inner">
            <?php foreach($testimonials as $index => $testimonial): ?>
            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
              <div class="box">
                <div class="client_info">
                  <div class="client_name">
                    <h5><?php echo $testimonial['name']; ?></h5>
                    <h6><?php echo $testimonial['subtitle']; ?></h6>
                  </div>
                  <i class="fa fa-quote-left" aria-hidden="true"></i>
                </div>
                <p><?php echo $testimonial['text']; ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="carousel_btn-box">
            <a class="carousel-control-prev" href="#customCarousel2" role="button" data-slide="prev">
              <i class="fa fa-angle-left" aria-hidden="true"></i>
              <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#customCarousel2" role="button" data-slide="next">
              <i class="fa fa-angle-right" aria-hidden="true"></i>
              <span class="sr-only">Next</span>
            </a>
          </div>
        </div>
      </div>
    </section>
    <?php
}

// კონტაქტის ფორმა
function renderContactForm() {
    ?>
    <section class="contact_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container">
        <h2>
          Get In Touch
        </h2>
      </div>
      <div class="row">
        <div class="col-md-7">
          <div class="form_container">
            <form action="contact_submit.php" method="post" novalidate>
            <div>
              <input type="text" name="full_name" placeholder="Full Name" required />
            </div>
            <div>
              <input type="email" name="email" placeholder="Email" required />
            </div>
            <div>
              <input type="text" name="phone" placeholder="Phone Number" />
            </div>
            <div>
              <input type="text" name="message" class="message-box" placeholder="Message" required />
            </div>
            <div class="btn_box">
              <button type="submit">SEND</button>
            </div>
          </form>
          </div>
        </div>
        <div class="col-md-5">
          <div class="img-box">
            <img src="images/contact-img.jpg" alt="">
          </div>
        </div>
      </div>
    </div>
  </section>
    <?php
}

// ინფო სექციის გენერაცია
function renderInfoSection($site_data, $navigation, $social_links, $latest_posts, $news) {
    ?>
    <section class="info_section">
      <div class="container">
        <div class="info_top">
          <div class="info_logo">
            <a href=""><img src="images/logo.png" alt=""></a>
          </div>
          <div class="info_form">
            <form action="">
              <input type="email" placeholder="Your email">
              <button>Subscribe</button>
            </form>
          </div>
        </div>
        <div class="info_bottom layout_padding2">
          <div class="row info_main_row">
            <div class="col-md-6 col-lg-3">
              <h5>Address</h5>
              <div class="info_contact">
                <a href=""><i class="fa fa-map-marker"></i><span><?php echo $site_data['location']; ?></span></a>
                <a href=""><i class="fa fa-phone"></i><span>Call <?php echo $site_data['phone']; ?></span></a>
                <a href=""><i class="fa fa-envelope"></i><span><?php echo $site_data['email']; ?></span></a>
              </div>
              <div class="social_box">
                <?php foreach($social_links as $platform => $url): ?>
                <a href="<?php echo $url; ?>"><i class="fa fa-<?php echo $platform; ?>"></i></a>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="info_links">
                <h5>Useful link</h5>
                <div class="info_links_menu">
                  <?php foreach($navigation as $nav): ?>
                  <a class="<?php echo $nav['active'] ? 'active' : ''; ?>" href="<?php echo $nav['url']; ?>">
                    <?php echo $nav['title']; ?>
                  </a>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="info_post">
                <h5>LATEST POSTS</h5>
                <?php foreach($latest_posts as $post): ?>
                <div class="post_box">
                  <div class="img-box"><img src="<?php echo $post['image']; ?>" alt=""></div>
                  <p><?php echo $post['title']; ?></p>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="col-md-6 col-lg-3">
              <div class="info_post">
                <h5>News</h5>
                <?php foreach($news as $item): ?>
                <div class="post_box">
                  <div class="img-box"><img src="<?php echo $item['image']; ?>" alt=""></div>
                  <p><?php echo $item['title']; ?></p>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php
}

// ფუთერის გენერაცია
function renderFooter($site_data) {
    ?>
    <footer class="footer_section">
      <div class="container">
        <p>
          &copy; <span id="displayYear"><?php echo $site_data['copyright_year']; ?></span> All Rights Reserved By
          <a href="https://html.design/"><?php echo $site_data['copyright_text']; ?></a>
        </p>
      </div>
    </footer>
    <?php
}