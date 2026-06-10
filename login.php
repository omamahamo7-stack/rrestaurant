<?php
session_start();
include "connect.php";
$message = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
if(password_verify($password,$user['password'])){

    include "jwt.php";

    $secret = "restaurant_secret";

    $token = createJWT([
        "id"=>$user['id'],
        "username"=>$user['username'],
        "exp"=>time()+3600
    ],$secret);

    $_SESSION['token'] = $token;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    header("Location: home.php");
    exit();

}else{
    $message = "Wrong password";
}
    }else{
        $message = "Email not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
<div class="box">
<h2>Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button type="submit">Login</button>
</form>
<p class="msg"><?php echo $message; ?></p>
<a href="index.php">Create Account</a>
</div>
</body>
</html>