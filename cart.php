<?php
include 'app/config.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$uid = $_SESSION['user_id'];

/* DELETE PRODUCT */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM cart WHERE id=? AND user_id=?");

    $stmt->bind_param("ii", $id, $uid);

    $stmt->execute();

    header("Location: cart.php");
    exit();
}

/* INCREASE QUANTITY */

if(isset($_GET['increase'])){

    $id = $_GET['increase'];

    $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE id='$id'");

    header("Location: cart.php");
    exit();
}

/* DECREASE QUANTITY */

if(isset($_GET['decrease'])){

    $id = $_GET['decrease'];

    $conn->query("UPDATE cart SET quantity = GREATEST(quantity - 1,1) WHERE id='$id'");

    header("Location: cart.php");
    exit();
}

/* FETCH CART */

$stmt = $conn->prepare("SELECT * FROM cart WHERE user_id=?");

$stmt->bind_param("i", $uid);

$stmt->execute();

$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>

<title>Your Cart</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#f5f5f5;
    padding:40px;
}

h1{
    margin-bottom:30px;
}

.cart-container{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.cart-card{
    background:white;
    padding:20px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.left{
    display:flex;
    gap:20px;
    align-items:center;
}

.left img{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:15px;
}

.qty{
    display:flex;
    align-items:center;
    gap:15px;
    margin-top:10px;
}

.qty a{
    text-decoration:none;
    background:#ff6f61;
    color:white;
    width:30px;
    height:30px;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:50%;
}

.delete-btn{
    text-decoration:none;
    background:red;
    color:white;
    padding:10px 18px;
    border-radius:30px;
}

.total-box{
    margin-top:40px;
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.checkout{
    margin-top:20px;
    display:inline-block;
    background:#ff6f61;
    color:white;
    padding:12px 25px;
    border-radius:30px;
    text-decoration:none;
}

</style>

</head>

<body>

<h1>🛒 Your Cart</h1>

<div class="cart-container">

<?php while($row = $result->fetch_assoc()) {

    $subtotal = $row['price'] * $row['quantity'];

    $total += $subtotal;
?>

<div class="cart-card">

    <div class="left">

        <img src="<?php echo $row['image']; ?>">

        <div>

            <h3><?php echo $row['product_name']; ?></h3>

            <p>₹<?php echo $row['price']; ?></p>

            <div class="qty">

                <a href="cart.php?decrease=<?php echo $row['id']; ?>">-</a>

                <span><?php echo $row['quantity']; ?></span>

                <a href="cart.php?increase=<?php echo $row['id']; ?>">+</a>

            </div>

            <p>Subtotal: ₹<?php echo $subtotal; ?></p>

        </div>

    </div>

    <a class="delete-btn" href="cart.php?delete=<?php echo $row['id']; ?>">
        Remove
    </a>

</div>

<?php } ?>

</div>

<div class="total-box">

    <h2>Total: ₹<?php echo $total; ?></h2>
</div>

 <div class="cart-buttons">

    <a class="checkout" href="#">
        Proceed to Checkout
    </a>

    <a class="back-btn" href="dashboard.php">
        ← Continue Shopping
    </a>
</div>
</div>


</body>
</html>