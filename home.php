<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home - Skate Shop</title>
<link rel="stylesheet" href="home.css">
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

<section class="intro">
<h1>Welcome to Skate Shop!</h1>
<p>Explore our latest collection of skates.</p>
</section>

<section class="photo-gallery">

<!-- PRODUCT 1 -->
<div class="photo-box">
<img src="skate1.jpeg">
<p class="name">Speed Demon</p>
<p class="price">₹100000</p>

<form action="add_to_cart.php" method="POST">
<input type="hidden" name="product_name" value="Speed Demon">
<input type="hidden" name="price" value="100000">
<button type="submit">Add to Cart</button>
</form>

</div>

<!-- PRODUCT 2 -->
<div class="photo-box">
<img src="skate2.jpeg">
<p class="name">Blazing Streak</p>
<p class="price">₹120000</p>

<form action="add_to_cart.php" method="POST">
<input type="hidden" name="product_name" value="Blazing Streak">
<input type="hidden" name="price" value="120000">
<button type="submit">Add to Cart</button>
</form>

</div>

<!-- PRODUCT 3 -->
<div class="photo-box">
<img src="skate3.jpeg">
<p class="name">Urban Flyer</p>
<p class="price">₹75000</p>

<form action="add_to_cart.php" method="POST">
<input type="hidden" name="product_name" value="Urban Flyer">
<input type="hidden" name="price" value="75000">
<button type="submit">Add to Cart</button>
</form>

</div>

<!-- PRODUCT 4 -->
<div class="photo-box">
<img src="skate4.jpeg">
<p class="name">Glide Master</p>
<p class="price">₹80000</p>

<form action="add_to_cart.php" method="POST">
<input type="hidden" name="product_name" value="Glide Master">
<input type="hidden" name="price" value="80000">
<button type="submit">Add to Cart</button>
</form>

</div>

<!-- PRODUCT 5 -->
<div class="photo-box">
<img src="skate5.jpeg">
<p class="name">Velocity King</p>
<p class="price">₹90000</p>

<form action="add_to_cart.php" method="POST">
<input type="hidden" name="product_name" value="Velocity King">
<input type="hidden" name="price" value="90000">
<button type="submit">Add to Cart</button>
</form>

</div>

</section>

</main>

</body>
</html>