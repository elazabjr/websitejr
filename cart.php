<?php include 'config.php'; ?>

<h2>Your Cart</h2>

<?php
$total = 0;

if(isset($_SESSION['cart'])):
foreach($_SESSION['cart'] as $id => $qty):

$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

$subtotal = $product['price'] * $qty;
$total += $subtotal;
?>

<p>
<?= $product['name'] ?> - 
<?= $qty ?> × <?= $product['price'] ?> EGP 
= <?= $subtotal ?> EGP
</p>

<?php endforeach; endif; ?>

<h3>Total: <?= $total ?> EGP</h3>

<a href="checkout.php">Checkout</a>