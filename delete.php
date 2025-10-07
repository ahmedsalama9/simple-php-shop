<?php
    require_once "config.php";

    $id= (int) $_GET['id'];
    $deleteRecord = $dbConnection->prepare("DELETE FROM products WHERE id=?");
    $deleteRecord->bind_param("i", $id);

    if ($deleteRecord->execute()) {
        echo"product is deleted";
    } else {
        echo"Product is not deleted";
    }

?>