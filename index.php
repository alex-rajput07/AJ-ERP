  <?php require_once('includes/config.php'); ?>
  <?php require_once('header.php'); ?>

  <!--Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark default-color">
    <a class="navbar-brand" href="#"><b>AJ ERP</b></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent-333" aria-controls="navbarSupportedContent-333" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent-333">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link" href="#">Home
            <span class="sr-only">(current)</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#features">Features</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#modules">Modules</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#about-us">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#contact">Contact</a>
        </li>
        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" id="navbarDropdownMenuLink-333" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">Dropdown
          </a>
          <div class="dropdown-menu dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
            <a class="dropdown-item" href="#">Action</a>
            <a class="dropdown-item" href="#">Another action</a>
            <a class="dropdown-item" href="#">Something else here</a>
          </div>
        </li> -->
      </ul>
      <ul class="navbar-nav ml-auto nav-flex-icons">
        
        <li class="nav-item dropdown">
          <?php if (isset($_SESSION['login'])) { ?>
          <a class="nav-link dropdown-toggle" id="navbarDropdownMenuLink-333" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-user mr-2"></i>Account
          </a>
          <div class="dropdown-menu dropdown-menu-right dropdown-default"
            aria-labelledby="navbarDropdownMenuLink-333">
            <a class="dropdown-item" href="<?php echo htmlspecialchars($_SESSION['user_type'], ENT_QUOTES, 'UTF-8'); ?>/dashboard.php">Dashboard</a>
            <a class="dropdown-item" href="#">My Profile</a>
            <a class="dropdown-item" href="logout.php">Logout</a>
          </div>
          <?php } else { ?>
          <a href="login.php" class="nav-link"><i class="fa fa-user mr-2"></i>User login</a>
          <?php } ?>
        </li>
      </ul>
    </div>
  </nav>
  <!--/.Navbar -->

  <div class="hero-section py-5 shadow-lg">
    <div class="container my-5">
      <div class="row">
        <div class="col-lg-6 my-auto">
          <h1 class="display-3 font-weight-bold animate__animated animate__fadeInLeft">AJ ERP: Empowering Indian Education</h1>
          <p class="py-lg-4 lead animate__animated animate__fadeInLeft animate__delay-1s">A comprehensive, fast, and intuitive ERP solution designed for schools and colleges across India. <br> Streamline operations, enhance learning, and drive growth.</p>
          <a href="#contact" class="btn btn-lg btn-primary animate__animated animate__fadeInUp animate__delay-2s mr-2">Request a Demo</a>
          <a href="login.php" class="btn btn-lg btn-outline-primary animate__animated animate__fadeInUp animate__delay-2s">Login</a>
        </div>
        <div class="col-lg-6 d-none d-lg-block">
          <img src="./assets/images/erp-dashboard-on-laptop.png" alt="AJ ERP Dashboard" class="img-fluid animate__animated animate__fadeInRight">
        </div>
      </div>
    </div>
  </div>

  <!-- Key ERP Features Section -->
  <section id="features" class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="font-weight-bold">The Complete Education Management System</h2>
        <p class="text-muted">Discover the powerful modules that make AJ ERP the ideal solution for your institution.</p>
      </div>
      <div class="row text-center" id="feature-cards">
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 shadow-sm feature-card">
            <div class="card-body">
              <div class="feature-icon bg-primary text-white rounded-circle mb-3"><i class="fas fa-user-graduate"></i></div>
              <h5 class="card-title font-weight-bold">Student Management</h5>
              <p class="card-text">Efficiently manage student admissions, records, attendance, and academic progress.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 shadow-sm feature-card">
            <div class="card-body">
              <div class="feature-icon bg-success text-white rounded-circle mb-3"><i class="fas fa-chalkboard-teacher"></i></div>
              <h5 class="card-title font-weight-bold">Faculty & Staff</h5>
              <p class="card-text">Handle staff profiles, payroll, leave management, and performance evaluations.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 shadow-sm feature-card">
            <div class="card-body">
              <div class="feature-icon bg-info text-white rounded-circle mb-3"><i class="fas fa-money-check-alt"></i></div>
              <h5 class="card-title font-weight-bold">Fee & Finance</h5>
              <p class="card-text">Automate fee collection, expense tracking, budgeting, and financial reporting.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 shadow-sm feature-card">
            <div class="card-body">
              <div class="feature-icon bg-warning text-white rounded-circle mb-3"><i class="fas fa-book-open"></i></div>
              <h5 class="card-title font-weight-bold">Academics & Courses</h5>
              <p class="card-text">Manage courses, subjects, timetables, and examination schedules with ease.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 shadow-sm feature-card">
            <div class="card-body">
              <div class="feature-icon bg-danger text-white rounded-circle mb-3"><i class="fas fa-bus"></i></div>
              <h5 class="card-title font-weight-bold">Transport Management</h5>
              <p class="card-text">Oversee vehicle routes, student transport, and driver information efficiently.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card h-100 shadow-sm feature-card">
            <div class="card-body">
              <div class="feature-icon bg-secondary text-white rounded-circle mb-3"><i class="fas fa-mobile-alt"></i></div>
              <h5 class="card-title font-weight-bold">Inventory & Library</h5>
              <p class="card-text">Track inventory, manage library resources, and streamline asset allocation.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About us -->
  <section id="about-us" class="py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 py-5 ">
          <h2 class="font-weight-bold">About <br>  AJ ERP System</h2>
          <div class="pr-lg-5">
            <p>AJ ERP is a leading educational ERP solution in India, dedicated to transforming institutions with cutting-edge technology. We provide a robust, scalable, and user-friendly platform that simplifies administrative tasks, enhances communication, and fosters a better learning environment. Our system is built with the unique needs of Indian educational institutions in mind, ensuring compliance and efficiency.</p>
            <p>With years of experience and a deep understanding of the education sector, AJ ERP is committed to delivering excellence. Our innovative features and dedicated support help institutions achieve their goals and prepare students for a brighter future.</p>
          </div>
          <a href="about-us.php" class="btn btn-secondary">Know More</a>
        </div>
        <div class="col-lg-6 about-us-image" style="background:url(./assets/images/indian-classroom-modern.jpg) center/cover no-repeat; border-radius: .75rem;">
        </div>
      </div>
    </div>
  </section>
  <style>
  .course-image
  {
    width:100%;
    height: 170px !important;
    object-fit: cover;
    object-position: center;
  }
  .hero-section {
    background: linear-gradient(-45deg, #e0e7ff, #f9fbff, #e0e7ff, #ffffff);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
  }
  @keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  .about-us-image {
    min-height: 400px;
  }
  .card.feature-card {
    transition: all .3s ease-in-out;
    border: 0;
    border-radius: .75rem;
  }
  .card.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px 0 rgba(0,0,0,0.15) !important;
  }
  .feature-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    font-size: 2rem;
    transition: all .3s ease-in-out;
  }
  .card.feature-card:hover .feature-icon {
    transform: scale(1.1) rotate(-15deg);
  }
  .testimonial-card {
    transition: all .3s ease-in-out;
    border-radius: .75rem;
  }
  .testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px 0 rgba(0,0,0,0.1) !important;
  }
  .achievement-card {
    transition: all .3s ease-in-out;
  }
  .achievement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px 0 rgba(255,255,255,0.2);
  }
  </style>   
  <!-- Why Choose Us Section -->
  <section id="why-choose-us" class="py-5 bg-light">
    <div class="text-center mb-5">
      <h2 class="font-weight-bold">Why Choose AJ ERP?</h2>
      <p class="text-muted">We provide the tools to build the future of education in India.</p>
    </div>

    <div class="container">
      <div class="row">
        <div class="col-md-4 text-center mb-4">
          <div class="p-4">
            <i class="fas fa-cogs fa-4x text-primary mb-3"></i>
            <h5 class="font-weight-bold">Fully Customizable</h5>
            <p class="text-muted">Tailor our ERP to fit the unique needs of your institution, from kindergarten to university.</p>
          </div>
        </div>
        <div class="col-md-4 text-center mb-4">
          <div class="p-4">
            <i class="fas fa-cloud fa-4x text-success mb-3"></i>
            <h5 class="font-weight-bold">Cloud-Based & Secure</h5>
            <p class="text-muted">Access your data anytime, anywhere with our secure, cloud-hosted platform. We ensure data privacy and security.</p>
          </div>
        </div>
        <div class="col-md-4 text-center mb-4">
          <div class="p-4">
            <i class="fas fa-headset fa-4x text-info mb-3"></i>
            <h5 class="font-weight-bold">Dedicated Support</h5>
            <p class="text-muted">Our expert support team is available to assist you with implementation, training, and ongoing queries.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Our Educators -->
  <section id="educators" class="py-5">
    <div class="text-center mb-5">
      <h2 class="font-weight-bold">Trusted by Leading Educators</h2>
      <p class="text-muted">Our platform is built with insights from experienced professionals in the Indian education sector.</p>
    </div>

    <div class="container">
      <div class="row">
        <?php for ($i = 0; $i < 3; $i++){ ?>
        <div class="col-lg-4 col-md-6 my-5">
          <div class="card h-100 animate__animated animate__fadeInUp">
            <div class="col-5 position-absolute" style="top:-50px">
              <img src="./assets/images/educator-<?php echo $i+1; ?>.jpg" alt="Expert Educator" class="mw-100 border rounded-circle" loading="lazy">
            </div>
            <div class="card-body pt-5 mt-4">
              <h5 class="card-title mb-0">Expert Educator</h5>
              <p><i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i> <i class="fa fa-star text-warning"></i></p>
              <p class="card-text">
                <b>Specialization: </b> [Subject] <br>
                <b>Experience: </b> [Years] Years
              </p>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </section>

  <!-- Acheivements -->
  <section class="py-5 text-white"  style="background:#3923a7">
    <div>
      <div class="container">
        <div class="row text-center text-lg-left">
          <div class="col-lg-6 pr-5">
            <h2>Our Achievements</h2>
            <p>We are proud of our journey in transforming education across India. Our commitment to excellence is reflected in our milestones.</p>

            <img src="./assets/images/indian-students-celebrating.jpg" alt="Achievements" class="img-fluid rounded" loading="lazy">
          </div>
          <div class="col-lg-6 my-auto">
            <div class="row">
              <div class="col-lg-6 mb-4">
                <div class="border rounded p-3 achievement-card">
                  <div class="card-body text-center">
                    <span><i class="text-warning fas fa-school fa-3x"></i></span>
                    <h2 class="my-2 font-weight-bold h1">500+</h2>
                    <hr class="border-warning">
                    <h4>Institutions Powered</h4>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 mb-4">
                <div class="border rounded p-3 achievement-card">
                  <div class="card-body text-center">
                    <span><i class="text-warning fas fa-user-graduate fa-3x"></i></span>
                    <h2 class="my-2 font-weight-bold h1">1M+</h2>
                    <hr class="border-warning">
                    <h4>Students Enrolled</h4>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 mb-4">
                <div class="border rounded p-3 achievement-card">
                  <div class="card-body text-center">
                    <span><i class="text-warning fas fa-chalkboard-teacher fa-3x"></i></span>
                    <h2 class="my-2 font-weight-bold h1">50k+</h2>
                    <hr class="border-warning">
                    <h4>Teachers Onboarded</h4>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 mb-4">
                <div class="border rounded p-3 achievement-card">
                  <div class="card-body text-center">
                    <span><i class="text-warning fas fa-award fa-3x"></i></span>
                    <h2 class="my-2 font-weight-bold h1">98%</h2>
                    <hr class="border-warning">
                    <h4>Client Satisfaction</h4>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Testimonials -->
  <section class="py-5">
    <div class="text-center mb-5">
      <h2 class="font-weight-bold">What People Say</h2>
      <p class="text-muted">Hear from educators and administrators who have transformed their institutions with AJ ERP.</p>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-md-6 mb-4 mb-md-0">
          <div class="border rounded position-relative testimonial-card">
            <div class="p-4 text-center">
              "AJ ERP has revolutionized our administrative processes. The platform is intuitive, powerful, and the support team is always responsive. It has significantly improved our efficiency and parent-teacher communication."
            </div>
            <i class="fa fa-quote-left fa-3x position-absolute" style="top:.5rem; left: .5rem; opacity:.2"></i>
          </div>
          <div class="text-center mt-n2">
            <img src="./assets/images/principal-sharma.jpg" alt="Principal Sharma" class="rounded-circle border" width="100" height="100" loading="lazy">
            <h6 class="mb-0 font-weight-bold">Principal Sharma</h6>
            <p><i>Delhi Public School</i></p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="border rounded position-relative testimonial-card">
            <div class="p-4 text-center">
              "The student and parent panels are fantastic. Our students are more engaged with their academics, and parents feel more connected to the school community. AJ ERP is a complete solution for modern Indian schools."
            </div>
            <i class="fa fa-quote-left fa-3x position-absolute" style="top:.5rem; left: .5rem; opacity:.2"></i>
          </div>
          <div class="text-center mt-n2">
            <img src="./assets/images/mrs-gupta.jpg" alt="Mrs. Gupta" class="rounded-circle border" width="100" height="100" loading="lazy">
            <h6 class="mb-0 font-weight-bold">Mrs. Gupta</h6>
            <p><i>Head of Academics, Mumbai International School</i></p>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Contact Section -->
  <section id="contact" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="font-weight-bold">Request a Free Demo</h2>
        <p class="text-muted">Have questions or want to see AJ ERP in action? Contact us today!</p>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-lg animate__animated animate__fadeInUp">
            <div class="card-body p-5">
              <form action="actions/contact.php" method="post">
                <div class="md-form mb-4">
                  <i class="fas fa-user prefix grey-text"></i>
                  <input type="text" id="contact-name" name="name" class="form-control" required>
                  <label for="contact-name">Your Name</label>
                </div>
                <div class="md-form mb-4">
                  <i class="fas fa-envelope prefix grey-text"></i>
                  <input type="email" id="contact-email" name="email" class="form-control" required>
                  <label for="contact-email">Your Email</label>
                </div>
                <div class="md-form mb-4">
                  <i class="fas fa-tag prefix grey-text"></i>
                  <input type="text" id="contact-subject" name="subject" class="form-control" required>
                  <label for="contact-subject">Subject</label>
                </div>
                <div class="md-form mb-4">
                  <i class="fas fa-pencil-alt prefix grey-text"></i>
                  <textarea id="contact-message" name="message" class="form-control md-textarea" rows="4" required></textarea>
                  <label for="contact-message">Your Message</label>
                </div>
                <button class="btn btn-primary btn-block btn-lg">Send Message</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer style="background:url(./assets/images/footer-background.jpg) center/cover no-repeat">
    <div  class="py-5 text-white" style="background:#000000bb"> 
      <div class="container-fluid">
          <div class="row">
            <div class="col-lg-4">
              <h5>Useful Links</h5>

              <ul class="fa-ul ml-4">
                <li><a href="#" class="text-light"><i class="fa-li fa fa-angle-right"></i>Home</a></li>
                <li><a href="#about-us" class="text-light"><i class="fa-li fa fa-angle-right"></i>About Us</a></li>
                <li><a href="#features" class="text-light"><i class="fa-li fa fa-angle-right"></i>Features</a></li>
                <li><a href="#" class="text-light"><i class="fa-li fa fa-angle-right"></i>Terms & Conditions</a></li>
                <li><a href="#" class="text-light"><i class="fa-li fa fa-angle-right"></i>Privacy Policy</a></li>
              </ul>
            </div>
            <div class="col-lg-4">
              <h5>Social Presence</h5>

              <div>
                <span class="fa-stack">
                  <i class="fa fa-circle fa-stack-2x"></i>
                  <i class="fab fa-facebook-f fa-stack-1x fa-inverse text-dark"></i>
                </span>
                <span class="fa-stack">
                  <i class="fa fa-circle fa-stack-2x"></i>
                  <i class="fab fa-instagram fa-stack-1x fa-inverse text-dark"></i>
                </span>
                <span class="fa-stack">
                  <i class="fa fa-circle fa-stack-2x"></i>
                  <i class="fab fa-twitter fa-stack-1x fa-inverse text-dark"></i>
                </span>
                <span class="fa-stack">
                  <i class="fa fa-circle fa-stack-2x"></i>
                  <i class="fab fa-linkedin fa-stack-1x fa-inverse text-dark"></i>
                </span>
                <span class="fa-stack">
                  <i class="fa fa-circle fa-stack-2x"></i>
                  <i class="fab fa-youtube fa-stack-1x fa-inverse text-dark"></i>
                </span>
              </div>
            </div>
            <div class="col-lg-3">
              <h5>Subscribe Now</h5>
              <form action="">
                <!-- Material input -->
                <div class="form-group text-white">
                  <input type="email" id="email-s" name="subscribe_email" class="form-control" placeholder="Your Email" required>
                </div>
                <button class="btn btn-secondary py-2 btn-block">Submit</button>
              </form>
            </div>
          </div>
      </div>
    </div>
  </footer>

  <section class="py-2 bg-dark text-light">
    <div class="container-fluid">
      Copyright 2024 All Rights Reseved. <a href="#" class="text-light">AJ ERP System</a>
    </div>
  </section>
  
  <script>
  document.addEventListener("DOMContentLoaded", function() {
    // Use Intersection Observer for animations to trigger on scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate__animated', 'animate__fadeInUp');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    // Observe elements that should animate on scroll
    document.querySelectorAll('#feature-cards .card, #about-us, #why-choose-us .p-4, #educators .card, #contact .card, #testimonials .testimonial-card, .achievement-card').forEach(card => {
      observer.observe(card);
    });
  });
  </script>

  <?php require_once('footer.php'); ?>
