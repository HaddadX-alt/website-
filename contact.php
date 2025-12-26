<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="author" content="Voguefa.com" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Voguefa eCommerce Website" />
  <meta name="description"
    content="Discover the latest women's fashion trends at Voguefa, shop weekly updated women's dresses, shoes, bags and accessories and get inspired by the greatest styles." />
  <meta name="keywords" content="women's fashion clothing,dresses,shoes,bags" />
  <title>Contact US | VOGUEFA Official Website</title>
  <!-- Style -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="./assets/css/style.css" />
</head>

<body>
  <!----------------------------- Header ----------------------------->
  <?php
  include ('header.php');
  ?>
  <!----------------------------- Main ----------------------------->
  <main class="content">
    <div class="page-title">
      <h1>Contact Us</h1>
      <nav class="breadcrumb-container" aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="./index.php" aria-label="Go to Home page">Home</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Contact Us
          </li>
        </ol>
      </nav>
    </div>
    <section class="contact">
      <div class="container">
        <div class="contact-title">
          <h2>Get In Touch</h2>
          <p>Use the form below to contact our sales team.</p>
        </div>
        <div class="row">
          <!-- Form Section -->
          <div class="col-8">
            <div class="contact-form">
              <form action="/submit" method="POST" novalidate>
                <!-- Name and Email -->
                <div class="contact-info mb-3">
                  <div class="contact-name">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name" required />
                  </div>

                  <div class="contact-email">
                    <label for="email">Your Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required />
                  </div>
                </div>
                <!-- Message -->
                <div class="contact-message mb-3">
                  <label for="message">Your Message</label>
                  <textarea id="message" name="message" rows="10" placeholder="Write your message here"
                    required></textarea>
                </div>
                <!-- Submit Button -->
                <div>
                  <button style="width: 20%;" class="button-animation" type="submit">Send Message</button>
                </div>
              </form>
            </div>
          </div>

          <!-- Contact Info Section -->
          <div class="col-4">
            <div class="contact-content phone-info">
              <h3>Phone:</h3>
              <p><a href="tel:1234567890">123-456-7890</a></p>
            </div>
            <div class="contact-content email-info">
              <h3>Email:</h3>
              <p>
                <a href="mailto:support@voguefa.com">support@voguefa.com</a>
              </p>
            </div>
            <div class="contact-content address-info">
              <h3>Address:</h3>
              <p>2163 Phillips Gap Rd, West Jefferson, NC, United States</p>
            </div>
            <div class="open-time-info">
              <h3>Open Time:</h3>
              <p>Mon - Sat: 10am - 8:00pm</p>
              <p>Sunday: 11am - 9:00pm</p>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>
  <!----------------------------- Footer ----------------------------->
  <footer>
        <div class="container">
            <div class="top-footer">
                <div class="row">
                    <!-- Logo and Brand Description -->
                    <div class="col-3">
                        <div class="footer-logo">
                            <a href="index.php" aria-label="Voguefa Home">
                                <img src="../assets/images/logo_white.webp" alt="Voguefa logo" />
                            </a>
                            <p>Discover women's clothing you didn’t know you needed.</p>
                        </div>
                    </div>

                    <!-- Information Section -->
                    <div class="col-3">
                        <nav class="footer-info footer-content">
                            <h2>Information</h2>
                            <ul>
                                <li><a class="underline-animation" href="#" aria-label="About Us">About Us</a></li>
                                <li><a class="underline-animation" href="#" aria-label="Our Stories">Our Stories</a>
                                </li>
                                <li><a class="underline-animation" href="#" aria-label="Size Guide">Size Guide</a></li>
                                <li>
                                    <a class="underline-animation" href="#"
                                        aria-label="Explore Career Opportunities">Career</a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <!-- Customer Services Section -->
                    <div class="col-3">
                        <nav class="footer-customer-services footer-content">
                            <h2>Customer Services</h2>
                            <ul>
                                <li>
                                    <a class="underline-animation" href="#" aria-label="Return and Refund">Return &
                                        Refund</a>
                                </li>
                                <li>
                                    <a class="underline-animation" href="#" aria-label="Privacy Policy">Privacy
                                        Policy</a>
                                </li>
                                <li>
                                    <a class="underline-animation" href="#" aria-label="Terms and Conditions">Terms &
                                        Conditions</a>
                                </li>
                                <li>
                                    <a class="underline-animation" href="#"
                                        aria-label="Frequently Asked Questions">Orders FAQs</a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <!-- Contact Section -->
                    <div class="col-3">
                        <address class="footer-contact footer-content">
                            <h2>Contact Us</h2>
                            <ul>
                                <li>
                                    <a class="underline-animation" href="mailto:support@voguefa.com"
                                        aria-label="Email Support at Voguefa">
                                        <i class="fa-solid fa-envelope"></i> support@voguefa.com
                                    </a>
                                </li>
                                <li>
                                    <a class="underline-animation" href="tel:1234567890"
                                        aria-label="Call Voguefa at 1234567890">
                                        <i class="fa-solid fa-phone"></i> 123-456-7890
                                    </a>
                                </li>
                            </ul>
                        </address>
                    </div>
                </div>
            </div>
            <!-- Bottom Footer -->
            <div class="bottom-footer">
                <div class="copyright">
                    <span>&copy; 2024 Voguefa. All Rights Reserved.</span>
                </div>
            </div>
        </div>
    </footer>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://kit.fontawesome.com/dec481ddd6.js"></script>
</body>
</html>