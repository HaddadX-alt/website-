<?php
include ('connect.php');

    if(isset($_POST['login'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $sql = "SELECT * FROM users WHERE `username`='$username' and `password`='$password';";
        $userDetails = mysqli_query($con, $sql);
        if($userDetails){
            session_start();
            $_SESSION['username']=$username;
            header('Location: index.php');
        }
        else{
            echo "<script>alert('Invalid username or password')</script>";
        }
    }
    ?>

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
    <title>Login | VOGUEFA Official Website</title>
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
            <h1>Login</h1>
            <nav class="breadcrumb-container" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                    <a href="index.php" aria-label="Go to Home page">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Login
                    </li>
                </ol>
            </nav>
        </div>
        <section class="login">
            <div class="container">
                <div class="row">
                    <div class="col-6 border-right">
                        <div class="login-form">
                            <div class="login-title">
                                <h2>Login</h2>
                            </div>
                            <form method="post">
                                <div class="mb-3">
                                    <label for="login-username">Username</label>
                                    <input name="username" type="text" placeholder="Enter your username" id="login-username">
                                </div>
                                <div class="mb-3">
                                    <label for="login-password">Password</label>
                                    <input name="password" type="password" placeholder="Enter your password" id="login-password">
                                </div>
                                <div class="btn_style">
                                    <button name="login" class="button-animation" type="submit">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>


                    <div class="col-6 changeW">
                        <div class="register-section">
                            <div class="login-title">
                                <h2>New Customer</h2>
                            </div>
                            <div class="register-text">
                                <p>
                                    Be part of our growing family of new customers!
                                    Join us today and unlock a world of exclusive benefits,
                                    offers, and personalized experiences.
                                </p>
                            </div>
                            <div class="btn_style">
                                <a href="register.php" class="button-animation">Register</a>
                            </div>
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