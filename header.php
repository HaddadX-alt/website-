<link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="../assets/css/style.css" />
<header>
      <!-- Top Header -->
      <div class="top-header">
        <div class="container">
          <div class="row align-items-center">
            <!-- Discount Section -->
            <div class="col-12 col-md-4">
              <div class="discount d-flex align-items-center">
                <img
                  src="../assets/images/icons/discount.webp"
                  alt="Black Friday Discount Icon"
                  loading="lazy"
                />
                <span class="ms-2">Black Friday Sale is Live Now</span>
              </div>
            </div>
            <!-- Shop Sale Section -->
            <div class="col-12 col-md-4 text-center">
              <div class="shop-sale">
                <span>
                  Buy More & Save Up to 50%
                  <a
                    class="underline-animation"
                    href="products.php"
                    aria-label="Shop Sale"
                    >Shop Sale</a
                  >
                </span>
              </div>
            </div>
            <!-- Contact Section -->
            <div class="col-12 col-md-4 text-center text-md-end">
              <div class="header-contact">
                <ul
                  class="list-unstyled d-flex justify-content-center justify-content-md-end gap-3"
                >
                  <li>
                    <a
                      class="underline-animation"
                      href="mailto:support@voguefa.com"
                      aria-label="Email Support"
                    >
                      <i class="fa-solid fa-envelope"></i> support@voguefa.com
                    </a>
                  </li>
                  <li>
                    <a
                      class="underline-animation"
                      href="tel:1234567890"
                      aria-label="Call Support"
                    >
                      <i class="fa-solid fa-phone"></i> 123-456-7890
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Bottom Header -->
      <div class="bottom-header">
        <div class="container">
          <div class="row align-items-center">
            <!-- Logo Section -->
            <div class="col-2">
              <div class="header-logo">
                <a href="index.php" aria-label="VogueFA Home">
                  <img
                    src="../assets/images/logo.webp"
                    alt="VogueFA Logo"
                    loading="lazy"
                  />
                </a>
              </div>
            </div>
            <!-- Navigation Menu -->
            <nav class="col-8">
              <ul
                class="navbar d-flex justify-content-center align-items-center list-unstyled gap-4"
              >
                <li>
                  <a class="underline-animation" href="index.php">Home</a>
                </li>
                <li>
                  <a class="underline-animation" href="about.php">About</a>
                </li>
                <li>
                  <a class="underline-animation" href="products.php"
                    >Products</a
                  >
                </li>
                <li>
                  <a class="underline-animation" href="faq.php">FAQ</a>
                </li>
                <li>
                  <a class="underline-animation" href="contact.php"
                    >Contact Us</a
                  >
                </li>
              </ul>
            </nav>
            Account & Cart Section -->
             <div class="col-2 text-end">
              <div class="header-account">
                <div class="user-account">
                  <div class="dropdown">
                    <input type="checkbox" id="dropdown" />
                    <label class="dropdown-icon" for="dropdown">
                      <div><i class="fa-regular fa-user"></i></div>
                    </label>
            <?php

             if(isset($_SESSION['username'])){
              $username = $_SESSION['username'];
             echo '
             <div class="dropdown-items">
                      <a class="login-item" href="signout.php">Sign out</a>
                      <span
                        >Don’t have an account?
                        <a href="register.php">Register</a></span>
                    </div>
                    ';
            } else {
              echo '
              <div class="dropdown-items">
                      <a class="login-item" href="login.php">Login</a>
                      <span
                        >Don’t have an account?
                        <a href="register.php">Register</a></span
                      >
                    </div>
                    ';
               }
               ?>
                    
                </div>
                </div>
                <div class="cart">
                  <a href="cart.php" aria-label="View Cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
