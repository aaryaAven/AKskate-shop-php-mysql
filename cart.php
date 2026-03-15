<?php
session_start();
include("connection.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM cart WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();

$grand_total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart - Skate Shop</title>

<link rel="stylesheet" href="cart.css">

</head>

<body>

<header>
<div class="logo">AK Skates</div>

<nav>
<ul>
<li><a href="home.php">HOME</a></li>
<li><a href="cart.php">CART</a></li>
<li><a href="about.php">ABOUT US</a></li>
<li><a href="contact.php">CONTACT</a></li>
</ul>
</nav>

</header>

<main>

<section class="cart">

<h1>Your Cart</h1>

<table id="cart-table">

<thead>
<tr>
<th>Skate Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

$total = $row['price'] * $row['quantity'];
$grand_total += $total;
?>

<tr>
<td><?php echo $row['product_name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>₹<?php echo $total; ?></td>

<td>
<a href="remove_cart.php?id=<?php echo $row['id']; ?>">Remove</a>
</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='5'>Your cart is empty</td></tr>";
}
?>

</tbody>
</table>

<div class="cart-summary">
<p id="grand-total"><b>Grand Total: ₹<?php echo $grand_total; ?></b></p>
</div>

<form action="checkout.php" method="POST">

<div class="checkout">
<input type="text" name="customer_name" placeholder="Enter your name" required>
<button type="submit">Checkout</button>
</div>

</form>

</section>

</main>

</body>
</html>