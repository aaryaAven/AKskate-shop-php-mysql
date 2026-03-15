<?php
session_start();
include("connection.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$sql = "SELECT * FROM cart WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();

$total_amount = 0;
$skate_names = "";

while($row = $result->fetch_assoc()){

$skate_names .= $row['product_name'].", ";
$total_amount += ($row['price'] * $row['quantity']);

}

$customer_name = "Customer"; // default name

// Insert purchase
$sql2 = "INSERT INTO purchases (customer_name, skate_names, total_amount) VALUES (?, ?, ?)";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("ssi",$customer_name,$skate_names,$total_amount);
$stmt2->execute();

// Clear cart after checkout
$sql3 = "DELETE FROM cart WHERE user_id=?";
$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param("i",$user_id);
$stmt3->execute();

echo "<h2>Order placed successfully!</h2>";
echo "<a href='home.php'>Continue Shopping</a>";
?>