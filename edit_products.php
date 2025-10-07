<?php 
include "config.php";
/*
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
*/ 

if (empty($_GET['id'])) {
    die("No Product Found");
}
?>

<!DOCTYPE html>
<html>
<head><title>edit Product</title><link rel="stylesheet" href="style.css"></head>
<body>
<h2>edit Product</h2> 


<form method="post">
<input type="text" name="name" placeholder="Product Name" required><br>
<input type="text" name="descrption" placeholder="Product description" required><br>
  <input type="number" step="0.01" name="price" placeholder="Price" required><br>
  <input type="file" name="image" placeholder="Image (filename or URL)" required><br>
  <button type="submit" name="save">save</button>
</form> 

<?php
    $id = (int)$_GET['id'];
    $sqlUpdated =mysqli_fetch_assoc(mysqli_query($dbConnection,"SELECT * FROM products WHERE id='$id' "));    


    if (empty($sqlUpdated) ) {
        return"No product found !";
    }
?>
<?php 

if (isset($_POST['save'])) {

    $updateName = $_POST['name'];
    $updateDesc = $_POST['descrption'];
    $updatePrice = $_POST['price'];
    $updateImg = $_POST['image'];

  

    $updateProduct = $dbConnection->prepare("UPDATE products SET name=?,descrption=?,Price=?,img=? WHERE id=?");
    $updateProduct->bind_param("ssdsi", $updateName,$updateDesc,$updatePrice,$updateImg,$id);

    if ($updateProduct->execute()) {
        echo "product is updated!";
    } else {
        echo "error occured";
    }


}
?>