<?php include 'app/config.php'; ?>

<form method="POST">
  <input type="text" name="name" placeholder="Product Name" required>
  <input type="number" name="price" placeholder="Price" required>
  <input type="text" name="image" placeholder="Image URL" required>
  <button>Add Product</button>
</form>

<?php
if ($_POST) {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $image = $_POST['image'];

  mysqli_query($conn, "INSERT INTO products(name,price,image) VALUES('$name','$price','$image')");
  echo "Product Added!";
}
?>