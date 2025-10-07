<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Login</h2>
<form method="post">
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit" name="login">Login</button>
</form> 


<?php
   if (isset($_POST['login'])) {

    $userName = $_POST['username'];
    $passWord =$_POST['password'];
    
    $userInfo = $dbConnection->prepare("SELECT * FROM users WHERE username=?");
    $userInfo->bind_param("s",$userName);
    $userInfo->execute();

    $userRes = $userInfo->get_result();

    if ($userRes->num_rows > 0) {
        $rows = $userRes->fetch_assoc();
           if (password_verify($passWord, $rows['password'])) {
               $_SESSION['user'] = $userName;
               header("Location: admin.php");
                exit();
           } else {
               echo "
                <p>Invalid Password</p>
               ";
           }
        
        } else {
            echo "
                <p>username and password are not correct!</p>
            ";
    }
        
}
   
?>