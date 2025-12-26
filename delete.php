<?php
include 'connect.php';
session_start();
if(isset($_POST['delete'])){
    if(isset($_SESSION['username'])){
        $id = $_POST['product_id'];
        $sql = "DELETE from `orders` where `product_id`='$id';";
        $result = mysqli_query($con, $sql);
        if($result){
            header('Location: cart.php');
        } else{
            die(mysqli_error($con));
        }
    }
}
?>