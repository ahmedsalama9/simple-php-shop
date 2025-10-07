<?php

    $host = "localhost";
    $username= "root";
    $password = "";
    $dbName="ecommerce";

    $dbConnection = new mysqli($host,$username,$password,$dbName);

    if ($dbConnection->connect_error) {
        die("Connetion Faild: " . $dbConnection->connect_error);
    } 

    session_start();

?>