<?php
session_start();
include("connection.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

$user_id = $_SESSION['user_id'];
$product_name = $_POST['product_name'];
$price = $_POST['price'];
$quantity = 1;

$sql = "INSERT INTO cart (user_id, product_name, price, quantity) VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isii", $user_id, $product_name, $price, $quantity);

if($stmt->execute()){
header("Location: cart.php");
}else{
echo "Error adding to cart";
}

}
?>