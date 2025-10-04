<?php
session_start();
if(isset($_SESSION["username"])){
   ?> <h1> <?php echo "Welcome " . $_SESSION["username"];
    ?></h1> <br>  <a href="logout.php" class="btn">Logout</a> <?php
}else{
   ?> <h1> <?php echo "Not logged in"; ?></h1> <br>
      <a href="login.php" class="btn">Try to log in.</a> <?php
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>

</body>
</html>