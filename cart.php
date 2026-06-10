<?php

include "../connect.php";
// include "jwt.php";
// $secret="restaurant_secret";
// session_start();
// if(!isset($_SESSION['token'])){
//     echo json_encode(["message"=>"Unauthorized"]);
//     exit();
//     }
//     $user=verifyJWT($_SESSION['token'],$secret);
//     if(!$user){
//         echo json_encode(["message"=>"Invalid Token"]);
//         exit();
//     }

header("Content-Type: application/json");

/* GET */


if($_SERVER['REQUEST_METHOD']=="GET"){

    $result = mysqli_query($conn,"SELECT * FROM cart");

    $data = [];

    while($row=mysqli_fetch_assoc($result)){
        $data[] = $row;
    }

    echo json_encode($data);
}

/* POST */

if($_SERVER['REQUEST_METHOD']=="POST"){

    $user_id = $_POST['user_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];

    mysqli_query($conn,
    "INSERT INTO cart(user_id,product_name,price)
    VALUES('$user_id','$product_name','$price')");

    echo json_encode([
        "message"=>"added"
    ]);
}

/* PUT */

if($_SERVER['REQUEST_METHOD']=="PUT"){

    parse_str(file_get_contents("php://input"),$_PUT);

    $id = $_PUT['id'];
    $price = $_PUT['price'];

    mysqli_query($conn,
    "UPDATE cart
     SET price='$price'
     WHERE id='$id'");

    echo json_encode([
        "message"=>"updated"
    ]);
}

/* DELETE */

if($_SERVER['REQUEST_METHOD']=="DELETE"){

    parse_str(file_get_contents("php://input"),$_DELETE);

    $id = $_DELETE['id'];

    mysqli_query($conn,
    "DELETE FROM cart
     WHERE id='$id'");

    echo json_encode([
        "message"=>"deleted"
    ]);
}

?>