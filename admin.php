<?php
    include "config.php";
/*
    if (!isset($_SESSION['user'])) {
      header("Location: login.php");
    }*/
?>

<!DOCTYPE html>
<html>
<head><title>Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Admin Panel</h2>
<a href="add_products.php">+ Add Product</a> | 
<a href="logout.php">Logout</a>
<hr>

<table>
  <thead>
  <tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Action</th>
  </tr>
  </thead>
  <tbod>
    <?php
      $getProduct = mysqli_query($dbConnection,"SELECT * FROM products");
      while ($productRes = $getProduct->fetch_assoc()) {
        echo"
          <tr class='product-record'  >
            <th>{$productRes['name']}</th>
            <th>{$productRes['descrption']}</th>
            <th>{$productRes['Price']}</th>
            <th>{$productRes['img']}</th> 
            <th>
            
            <a href='edit_products.php?id={$productRes['id']}' target='_blank'>Edit</a>
            <a href='delete.php?id={$productRes['id']}' class='prodcut-delete' data-id='<?= {$productRes['id']}?>' target='_blank' >delete</a>
            </th>
          </tr> 
        "; 

        
      }
    ?>
  </tbod>
</table> 
<script>
  document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".prodcut-delete").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (confirm("are you sure to delete this product?")) {
        fetch('delete.php?id=' + btn.dataset.id).then(() => {
          btn.closest('.product-record').remove();
        });
      }
    });
  });
});

</script>
</body>
</html>
