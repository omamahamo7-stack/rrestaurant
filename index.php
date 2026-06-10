<?php
include "connect.php";
$message = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    if($username != '' && $email != '' && $password != ''){
        $sql = "SELECT * FROM users WHERE email='$email'";
        $check = mysqli_query($conn,$sql);
        if(mysqli_num_rows($check) > 0){
            $message = "Email already exists";
        }else{
            $insert = "INSERT INTO users(username,email,password)
                       VALUES('$username','$email','$password')";
            if(mysqli_query($conn,$insert)){
                header("Location: login.php");
                exit();
            }else{
                $message = "Error";
            }
        }
    }else{
        $message = "Please fill all fields";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class='box'>
           <h2>Create Account</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" >
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">creat an account</button>
    </form>
    <p class="msg"> <?php echo $message; ?> </p>
    <a href="login.php">Login</a>
    </div>
</body>
</html>