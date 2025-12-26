<?php
include ('connect.php');
?>

<?php
session_start();
if(isset($_POST['update'])){
    if(isset($_SESSION['username'])){
        $id = $_POST['product_id'];
        $product_quantity = $_POST['product_quantity'];
        $product_price = $_POST['product_price']*$product_quantity;
        $sql = "UPDATE `orders` set `product_quantity` =$product_quantity where `product_id`='$id';";
        $result = mysqli_query($con, $sql);
        $sql = "update `orders` set 'product_quantity' = $product_quantity;";
        $result= mysqli_query($con,$sql);
        if($result){
            header('Location: cart.php');
        } else{
            die(mysqli_error($con));
        }
    }
}
?>