<?php
include 'app/config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

/* ADD TO CART */

if (isset($_POST['cart'])) {

    $uid = $_SESSION['user_id'];

    $product = $_POST['product_name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO cart(user_id, product_name, price, image) VALUES(?,?,?,?)");

    $stmt->bind_param("isis", $uid, $product, $price, $image);

    if($stmt->execute()){

        $_SESSION['popup'] = "show";

        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Craftsvy Store</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#f6f1f1;
    color:#4b1e1e;
}

/* NAVBAR */

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:25px 60px;
    background:#f6f1f1;
}

.logo{
    font-size:50px;
    font-weight:700;
    color:#4b1e1e;
}

.nav-links{
    display:flex;
    align-items:center;
    gap:30px;
}

.nav-links a{
    text-decoration:none;
    color:#4b1e1e;
    font-size:17px;
    transition:0.3s;
}

.nav-links a:hover{
    opacity:0.6;
}

/* HERO */

.hero{
    text-align:center;
    padding:80px 20px;
}

.hero h1{
    font-size:52px;
    font-weight:500;
    margin-bottom:20px;
}

.hero p{
    font-size:18px;
    color:#7b5c5c;
}

/* PRODUCTS */

.products{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:40px;
    padding:60px;
}

/* CARD */

.card{
    background:transparent;
    transition:0.3s ease;
}

.card:hover{
    transform:translateY(-10px);
}

.card img{
    width:100%;
    height:420px;
    object-fit:cover;
}

.card-body{
    text-align:center;
    padding-top:20px;
}

.card-body h3{
    font-size:24px;
    margin-bottom:10px;
    font-weight:500;
}

.card-body p{
    margin-bottom:20px;
    color:#7b5c5c;
}

/* BUTTON */

button{
    width:100%;
    background:#4b1e1e;
    color:white;
    border:none;
    padding:14px;
    cursor:pointer;
    transition:0.3s;
    font-size:15px;
}

button:hover{
    background:#2a0f0f;
}

/* POPUP */

.popup-card{
    position:fixed;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    background:white;
    padding:35px 50px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.2);
    text-align:center;
    z-index:9999;
    display:none;
    animation:popupShow 0.4s ease;
    min-width:350px;
}

.popup-card h2{
    color:#4b1e1e;
    margin-bottom:10px;
    font-size:30px;
}

.popup-card p{
    color:#777;
    font-size:16px;
}

@keyframes popupShow{

    from{
        opacity:0;
        transform:translate(-50%,-40%) scale(0.8);
    }

    to{
        opacity:1;
        transform:translate(-50%,-50%) scale(1);
    }
}

/* FOOTER */

.footer{
    background:#efe8e8;
    padding:80px 60px;
    margin-top:80px;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:50px;
}

.footer h3{
    margin-bottom:20px;
}

.footer p{
    margin-bottom:10px;
    color:#6d4b4b;
}

.footer-logo{
    font-size:42px;
    font-weight:bold;
}

/* MOBILE */

@media(max-width:992px){

    .products{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:768px){

    .navbar{
        flex-direction:column;
        gap:20px;
    }

    .products{
        grid-template-columns:1fr;
    }

    .hero h1{
        font-size:36px;
    }
}

</style>

</head>

<body>

<?php
if(isset($_SESSION['popup'])){

    echo "
    <script>

    window.onload = function(){

        const popup = document.getElementById('popup');

        popup.style.display = 'block';

        setTimeout(function(){

            popup.style.display = 'none';

        },2500);

    }

    </script>
    ";

    unset($_SESSION['popup']);
}
?>

<!-- POPUP -->

<div id="popup" class="popup-card">

    <h2>🛒 Added to Cart</h2>

    <p>Your product was added successfully.</p>

</div>

<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">Craftsvy</div>

    <div class="nav-links">

        <a href="dashboard.php">Home</a>

         <a href="#">About</a>

        <a href="#contact">Contact</a>

        <a href="cart.php">🛒 Cart</a>

        <a href="logout.php">Logout</a>

    </div>

</div>

<!-- HERO -->

<div class="hero">

    <h1>Crochet Collection</h1>

    <p>Handmade with love.</p>

</div>

<!-- PRODUCTS -->

<div class="products">

    <!-- PRODUCT 1 -->

    <div class="card">

        <img src="assets/images/bouquet.jpeg">

        <div class="card-body">

            <h3>Crochet Bouquet</h3>

            <p>₹499</p>

            <form method="POST">

                <input type="hidden" name="product_name" value="Crochet Bouquet">

                <input type="hidden" name="price" value="499">

                <input type="hidden" name="image" value="assets/images/bouquet.jpeg">

                <button type="submit" name="cart">
                    Add to Cart
                </button>

            </form>

        </div>

    </div>

    <!-- PRODUCT 2 -->

    <div class="card">

        <img src="assets/images/panda.jpeg">

        <div class="card-body">

            <h3>Panda Keychain</h3>

            <p>₹120</p>

            <form method="POST">

                <input type="hidden" name="product_name" value="Panda Keychain">

                <input type="hidden" name="price" value="120">

                <input type="hidden" name="image" value="assets/images/panda.jpeg">

                <button type="submit" name="cart">
                    Add to Cart
                </button>

            </form>

        </div>

    </div>

    <!-- PRODUCT 3 -->

    <div class="card">

        <img src="assets/images/mushroom.jpeg">

        <div class="card-body">

            <h3>Mushroom Holder</h3>

            <p>₹120</p>

            <form method="POST">

                <input type="hidden" name="product_name" value="Mushroom Holder">

                <input type="hidden" name="price" value="120">

                <input type="hidden" name="image" value="assets/images/mushroom.jpeg">

                <button type="submit" name="cart">
                    Add to Cart
                </button>

            </form>

        </div>

    </div>

    <!-- PRODUCT 4 -->

    <div class="card">

        <img src="assets/images/candle.jpeg">

        <div class="card-body">

            <h3>Candle Decoration</h3>

            <p>₹499</p>

            <form method="POST">

                <input type="hidden" name="product_name" value="Candle Decoration">

                <input type="hidden" name="price" value="499">

                <input type="hidden" name="image" value="assets/images/candle.jpeg">

                <button type="submit" name="cart">
                    Add to Cart
                </button>

            </form>

        </div>

    </div>

    <!-- PRODUCT 5 -->

    <div class="card">

        <img src="assets/images/dog.jpeg">

        <div class="card-body">

            <h3>Dog Plushie</h3>

            <p>₹550</p>

            <form method="POST">

                <input type="hidden" name="product_name" value="Dog Plushie">

                <input type="hidden" name="price" value="550">

                <input type="hidden" name="image" value="assets/images/dog.jpeg">

                <button type="submit" name="cart">
                    Add to Cart
                </button>

            </form>

        </div>

    </div>

    <!-- PRODUCT 6 -->

    <div class="card">

        <img src="assets/images/watermelon.jpeg">

        <div class="card-body">

            <h3>Watermelon Keychain</h3>

            <p>₹100</p>

            <form method="POST">

                <input type="hidden" name="product_name" value="Watermelon Keychain">

                <input type="hidden" name="price" value="100">

                <input type="hidden" name="image" value="assets/images/watermelon.jpeg">

                <button type="submit" name="cart">
                    Add to Cart
                </button>

            </form>

        </div>

    </div>

    <!-- PRODUCT 7 -->

    <div class="card">

        <img src="assets/images/burger.jpeg">

        <div class="card-body">

            <h3>Burger Keychain</h3>

            <p>₹100</p>

            <form method="POST">

                <input type="hidden" name="product_name" value="Burger Keychain">

                <input type="hidden" name="price" value="100">

                <input type="hidden" name="image" value="assets/images/burger.jpeg">

                <button type="submit" name="cart">
                    Add to Cart
                </button>

            </form>

        </div>

    </div>


</div>

<!-- FOOTER -->

<footer class="footer">

    <div class="footer-grid">

        <div>

            <h2 class="footer-logo">Craftsvy</h2>

            <p>Handmade With Love.</p>

        </div>

       <div id="contact">

    <h3>Contact</h3>

    <p>
        E-MAIL:
        <a href="mailto:97valerie.m@gmail.com">
         97valerie.m@gmail.com
        </a>
    </p>

    <p>
        PHONE:
        <a href="tel:+919876543210">
            +91 9876543210
        </a>
    </p>

    <p>
       INSTA:
        <a href="https://www.instagram.com/craftsvy?igsh=MXE2d3cxYnY1bzJhcg==" target="_blank">
            craftsvy
        </a>
    </p>


</div>

        <div>

            <p>@copywrite Valerie Miranda 2026 | Craftsvy</p>

        </div>


    </div>

</footer>

<script>

function togglePassword(){

    const password = document.getElementById("password");

    if(password.type === "password"){

        password.type = "text";

    }else{

        password.type = "password";

    }
}

</script>

</body>
</html>