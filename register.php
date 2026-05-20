<?php include 'app/config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title> Craftsvy </title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
<div class="card glass p-4 animate">

<h3>Create Account</h3>

<form method="POST">
<input type="text" name="name" placeholder="Name" class="form-control my-2" required>

<input type="email" name="email" id="email" placeholder="Email" class="form-control my-2" required onblur="checkEmail()">

<input type="password" name="password" id="password" placeholder="Password" class="form-control my-2" required>

<input type="password" id="confirm" placeholder="Confirm Password" class="form-control my-2" required>

<button class="btn btn-success w-100">Register</button>
</form>

<a href="index.php">Already have account?</a>

</div>
</div>

<script src="script.js"></script>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = $_POST['name'];
  $email = $_POST['email'];
 $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
  $stmt->bind_param("sss", $name, $email, $password);

  $stmt->execute();

  echo "<script>alert('Registered Successfully');</script>";
}
?>