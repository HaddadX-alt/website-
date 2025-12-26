<?php
include 'connect.php';
?>

<?php

if(isset($_POST['update'])){
    if(isset($_SESSION['username'])){
        $id = $_POST['product_id'];
        $product_quantity = $_POST['product_quantity'];
        $product_price = $_POST['product_price']*$product_quantity;
        $sql = "UPDATE `orders` set `product_quantity` =$product_quantity where `product_id`='$id';";
        $result = mysqli_query($con, $sql);
        if($result){
            header('Location: cart.php');
        } else{
            die(mysqli_error($con));
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="View and manage your selected items in your shopping cart. Update quantities, remove products, and proceed to checkout with ease.">
    <link rel="stylesheet" href="../styles/reset.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/cart.css" />
   
    <title>Cart | VOGUEFA Official Website</title>
</head>
<body>
    
    <main>
        <?php 
         session_start();
         include ('header.php');
         if(isset($_SESSION['username'])){
        $username = $_SESSION['username'];
        $sql =  "SELECT * from orders  where `username` = '$username';";
        $result = mysqli_query($con, $sql);
        if($result){
            $hasItems = false;
            $total = 0;
            echo '<div id="cont">';
            while($row = mysqli_fetch_array($result)){
                $hasItems=true;
                $product_id = $row['product_id'];
                $product_name = $row['product_name'];
                $product_image = $row['product_image'];
                $product_quantity = $row['product_quantity'];
                $product_price = $row['product_price']*$product_quantity;
                $total += $product_price;
 
                echo '
               
                <div>
                <img src="' . $product_image .'" alt="' . $product_name . '">
                <h3>' . $product_name. '</h3>
                <h5>' . $product_price .' JD</h5>
                <form  method="post">
                <input name="product_image" type="hidden" value="'. $product_image .'">
                <input name="product_name" type="hidden" value="'. $product_name .'">
                <input name="product_price" type="hidden" value="'. $product_price .'"   >
                <input name="product_id" type="hidden" value="'. $product_id .'"   >
                <input name="product_quantity" id="product-quantity" type="number" min="1", max="8" value="'. $product_quantity .'"  >
                 <button type="submit" class="btn btn-primary" name="update">Update</button>
                </form>
                <form action="delete.php" method="post">
                <input name="product_image" type="hidden" value="'. $product_image .'">
                <input name="product_name" type="hidden" value="'. $product_name .'">
                <input name="product_price" type="hidden" value="'. $product_price .'"   >
                <input name="product_id" type="hidden" value="'. $product_id .'"   >
                <input name="product_quantity" type="hidden" value="'. $product_quantity .'"  >
                <button type="submit" class="btn btn-danger" name="delete">Delete</button>
                </form>
                </div>';                
                }
                echo'
                </div>
                ';
            
            }
           
            if($hasItems==false){
                echo '<h3>No items in the cart</h3>';
            }
        }
        

        ?>

<footer style="bottom:0; width:100%">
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

    </main>
 
    
   
</body>
</html>