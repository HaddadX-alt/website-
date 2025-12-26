<?php
include 'connect.php';
session_start(); 
    if(isset($_POST['addToCart'])){
      if(isset($_SESSION['username'])){
        $name = $_POST['product_name'];
        $image = $_POST['product_image'];
        $price = $_POST['product_price'];
        $quantity = $_POST['product_quantity'];
        $user = $_SESSION['username'];
        $sql = "INSERT INTO `orders` (`product_name`, `product_image`, `product_price`,`product_quantity`, `username`)
        VALUES ('$name', '$image', $price, $quantity, '$user')";
 
        $result = mysqli_query($con, $sql);
       
        if($result){
            echo "<script>
            alert('Item added to cart');
          </script>";
        }
    }  else{
    echo "<script>
    alert('Please log in first');
  </script>";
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
  <title>Products | VOGUEFA Official Website</title>
  <!-- Style -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="./assets/css/style.css" />
</head>

<body>
  <!----------------------------- Header ----------------------------->
  <?php
    include ('header.php');
    ?>

  <!--Main-->
  <main class="content">
    <div class="page-title">
      <h1>Products</h1>
      <nav class="breadcrumb-container" aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="index.php" aria-label="Go to Home page">Home</a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Products
          </li>
        </ol>
      </nav>
    </div>
    <!----------------------------- Products ----------------------------->
    <div class="container">
      <div class="products-sorting">
        <div class="product-sortby d-flex align-items-center">
          <label for="sortby">Sort by:</label>
          <select class="form-select" aria-label="Default select example" id="sortby">
            <option selected>Select sorting</option>
            <option value="1">Alphabetically, A-Z</option>
            <option value="2">Alphabetically, Z-A</option>
            <option value="3">Price, low to high</option>
            <option value="4">Price, high to low</option>
          </select>
        </div>
        <div class="product-gridview">
          <ul>
            <li>
              <button class="grid-btn active" onclick="changeGridColumns(3, this)" aria-label="3 columns view">
                <svg class="icon" width="22" height="20" viewBox="0 0 22 20" fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <circle cx="3" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="11" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="19" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="3" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="11" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="19" cy="14" r="2.5" stroke="#181818"></circle>
                </svg>
              </button>
            </li>
            <li>
              <button class="grid-btn" onclick="changeGridColumns(4, this)" aria-label="4 columns view">
                <svg class="icon" width="30" height="20" viewBox="0 0 30 20" fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <circle cx="3" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="11" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="19" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="27" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="3" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="11" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="19" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="27" cy="14" r="2.5" stroke="#181818"></circle>
                </svg>
              </button>
            </li>
            <li>
              <button class="grid-btn" onclick="changeGridColumns(5, this)" aria-label="5 columns view">
                <svg class="icon" width="38" height="20" viewBox="0 0 38 20" fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <circle cx="3" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="11" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="19" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="27" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="35" cy="6" r="2.5" stroke="#181818"></circle>
                  <circle cx="3" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="11" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="19" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="27" cy="14" r="2.5" stroke="#181818"></circle>
                  <circle cx="35" cy="14" r="2.5" stroke="#181818"></circle>
                </svg>
              </button>
            </li>
          </ul>
        </div>
        
      </div>
      <?php
        $sql="select * from products";
        $result = mysqli_query($con, $sql);
        if($result){
          echo '<div class="product-view colGrid-3">';
          while($row=mysqli_fetch_array($result)){
            $id =$row['product_id'];
            $name =$row['product_name'];
            $price =$row['product_price'];
            $image =$row['product_image'];

            echo'
            <div class="card">
            <a href="#cart">
            <img class="card-img-top" src=" '.$image.' " alt="Card image cap" />
            <iv cdlass="card-body">
              <h2 class="card-title">'. $name. '</h2>
              <p class="card-text">'. $price .'</p>
              <form action="" method="post">
            <input type="hidden" name="product_image", value="' .$image. '">
            <input type="hidden" name="product_name", value="' .$name. '">
            <input type="hidden" name="product_price", value="' .$price. '">
            <input type="number", id="product_quantity", name="product_quantity", min="1", max="8", value="1", required>
             <button name="addToCart" class="button-animation">Add To Cart</button>
           
               </form>
            </div>
          
          </a>
        </div>
            ';
          }

        echo'
        </div>
        ';

        }
      
       
        ?>



        
          </a>
        </div>

      </div>

    </div>
    
  </main>
  <!----------------------------- Footer ----------------------------->
  <footer>
    <div class="container">
      <div class="top-footer">
        <div class="row">
          <!-- Logo and Brand Description -->
          <div class="col-3">
            <div class="footer-logo">
              <a href="./index.html" aria-label="Voguefa Home">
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
                <li><a class="underline-animation" href="#" aria-label="Our Stories">Our Stories</a></li>
                <li><a class="underline-animation" href="#" aria-label="Size Guide">Size Guide</a></li>
                <li>
                  <a class="underline-animation" href="#" aria-label="Explore Career Opportunities">Career</a>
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
                  <a class="underline-animation" href="#" aria-label="Return and Refund">Return & Refund</a>
                </li>
                <li>
                  <a class="underline-animation" href="#" aria-label="Privacy Policy">Privacy Policy</a>
                </li>
                <li>
                  <a class="underline-animation" href="#" aria-label="Terms and Conditions">Terms & Conditions</a>
                </li>
                <li>
                  <a class="underline-animation" href="#" aria-label="Frequently Asked Questions">Orders FAQs</a>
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
                  <a class="underline-animation" href="tel:1234567890" aria-label="Call Voguefa at 1234567890">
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
  <script src="../assets/js/products.js"></script>
</body>

</html>