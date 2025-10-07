<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title> Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1> Shop</h1>
<div class="products">
    <?php
        $getSql = mysqli_query($dbConnection,"SELECT * FROM products");

        while ($proFinal = $getSql->fetch_assoc()) {
        echo"
            <div>   
                <h3>{$proFinal['name']}</h3>
                <p>{$proFinal['Price']}</p>
            </div>
        ";
        }
    ?>
</div>

</body>
</html>
