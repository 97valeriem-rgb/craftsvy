<?php
include 'app/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

   if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user'] = $user['name'];
    $_SESSION['user_id'] = $user['id'];

    header("Location: dashboard.php");
    exit();

} else {
        $error = "Invalid login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Craftsvy | Crochet Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">

<div class="card p-4 shadow">

<h3>Login</h3>

<?php
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">

    <input 
        type="email" 
        name="email" 
        class="form-control my-2" 
        placeholder="Email" 
        required
    >

    <div class="password-box">

    <input 
        type="password" 
        name="password" 
        id="password"
        class="form-control my-2"
        placeholder="Password"
        required
    >

    <span class="toggle-password" onclick="togglePassword()">
        👁️
    </span>

</div>

    <button class="btn btn-primary w-100">
        Login
    </button>

</form>
<a href="register.php">Create account</a>

</div>
</div>

<div class="logo" style="display:flex;align-items:center;gap:12px;">

    <img src="assets/images/logo.jpeg" width="60">

    <span>Craftsvy</span>

</div>

<footer class="footer">

<div class="footer-grid">

    <div>
        <h2 class="footer-logo">Craftsvy</h2>
        <p>Handmade crochet with love.</p>
    </div>

    <div>
        <h3>Store Policy</h3>
        <p>Shipping Policy</p>
        <p>Refund Policy</p>
        <p>Terms & Conditions</p>
    </div>

    <div>
        <h3>Contact</h3>
        <p>craftsvy@gmail.com</p>
        <p>+91 9876543210</p>
    </div>

</div>

<footer class="footer">

<div class="footer-grid">

    <div>
        <h2 class="footer-logo">Craftsvy</h2>
        <p>Handmade crochet with love.</p>
    </div>

    <div>
        <h3>Store Policy</h3>
        <p>Shipping Policy</p>
        <p>Refund Policy</p>
        <p>Terms & Conditions</p>
    </div>

    <div>
        <h3>Contact</h3>
        <p>craftsvy@gmail.com</p>
        <p>+91 9876543210</p>
    </div>

</div>

</footer>
</footer>

<script>

function togglePassword(){

    const password = document.getElementById("password");

    if(password.type === "password"){
        password.type = "text";
    }
    else{
        password.type = "password";
    }
}

</script>

</body>
</html>