<?php

//var_dump($_POST);

function canLogin ($email, $wachtwoord){
  if ($email ==="jenaam@shop.com" && $wachtwoord ==="12345isnotsecure"){
    return true;
  } else {
    return false;
  }
}

if (!empty($_POST)){
  //er is verzonden!
  $email = $_POST['username'];
  $wachtwoord = $_POST['password'];
  if(canLogin($email, $wachtwoord)){
    //login
    session_start();
    $_SESSION["username"] = $email;
    header("Location: index.php");
  }else{
    //error
    $error = true;
  }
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

<div id="site">
  <form action="" method="post">
    <h1>Log in</h1>
    
  
   
  <div class="form form--login">
    <label for="username">Username</label>
    <input type="text" id="username" name="username">
  
    <label for="password">Password</label>
    <input type="password" id="password" name="password">
     <?php if(isset($error)):?>
    <div class="alert">That password was incorrect. Please try again</div>
    <?php endif;?>
  </div> 
  <input type="submit" value="Log in" class="btn">
</form>
</div>
</body>
</html>