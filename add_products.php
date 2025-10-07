<?php 
include "config.php";
/*
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
*/
?>

<!DOCTYPE html>
<html>
<head><title>Add Product</title><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Add Product</h2>
<form method="post">
<input type="text" name="name" placeholder="Product Name" required><br>
<input type="text" name="descrption" placeholder="Product description" required><br>
  <input type="number" step="0.01" name="price" placeholder="Price" required><br>
  <input type="file" name="image" placeholder="Image (filename or URL)" required><br>
  <button type="submit" name="add">Add</button>
</form>


<?php

if (isset($_POST['add'])) {
    $productName = $_POST['name'];
    $proudctDesc = $_POST['descrption'];
    $productPrice = $_POST['price'];
    $productImg = $_POST['image'];

    $productInsert = $dbConnection->prepare("INSERT INTO products (name, descrption,Price,img) VALUES (?,?,?,?) ");
    $productInsert->bind_param("ssds", $productName,$proudctDesc,$productPrice,$productImg);
    $productInsert->execute();

    $productResult = $productInsert->get_result();  

} else {
    echo "No product to add !";
}



?>