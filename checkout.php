<?php include 'config.php'; ?>

<h2>Checkout</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br>
    <input type="text" name="phone" placeholder="Phone" required><br>
    <input type="text" name="address" placeholder="Address" required><br>

    <select name="payment">
        <option>Cash on Delivery</option>
        <option>Credit Card</option>
    </select><br>

    <button type="submit">Place Order</button>
</form>

<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    echo "✅ Order Placed Successfully!";
    unset($_SESSION['cart']);
}
?>