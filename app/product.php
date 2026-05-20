<?php
function getProducts($conn) {
    return $conn->query("SELECT * FROM products");
}
?>