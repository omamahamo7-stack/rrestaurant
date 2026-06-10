<?php

session_start();
echo "<p>JWT Token:</p>";
echo $_SESSION['token'];

include "connect.php";

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$section = "meals";

if(isset($_GET['section'])){
    $section = $_GET['section'];
}

/* ADD TO CART */

if(isset($_GET['add'])){

    $name = $_GET['name'];
    $price = $_GET['price'];

    $insert = "INSERT INTO cart(user_id,product_name,price)
               VALUES('$user_id','$name','$price')";

    mysqli_query($conn,$insert);
}

/* DELETE FROM CART */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM cart WHERE id='$id'");
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Document</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

    <h1>🍔 Food Restaurant</h1>

    <div class="nav-right">

        Welcome
        <?php echo $_SESSION['username']; ?>

        <a href="logout.php">Logout</a>

    </div>

</div>

<!-- MAIN -->

<div class="container">

    <!-- MENU -->

    <div class="menu">

        <div class="buttons">

            <a href="home.php?section=meals">
                Meals 🍽️
            </a>

            <a href="home.php?section=drinks">
                Drinks 🥤
            </a>

        </div>

        <!-- MEALS -->

        <?php if($section == "meals"){ ?>

        <div class="grid">

            <!-- BURGER -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400">

                <h3>Burger</h3>

                <p>$5</p>

                <a href="home.php?add=1&section=meals&name=Burger&price=5">
                    Add To Cart
                </a>

            </div>

            <!-- PIZZA -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=400">

                <h3>Pizza</h3>

                <p>$8</p>

                <a href="home.php?add=1&section=meals&name=Pizza&price=8">
                    Add To Cart
                </a>

            </div>

            <!-- PASTA -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=400">

                <h3>Pasta</h3>

                <p>$7</p>

                <a href="home.php?add=1&section=meals&name=Pasta&price=7">
                    Add To Cart
                </a>

            </div>

            <!-- SHAWARMA -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1600891964092-4316c288032e?w=400">

                <h3>Shawarma</h3>

                <p>$6</p>

                <a href="home.php?add=1&section=meals&name=Shawarma&price=6">
                    Add To Cart
                </a>

            </div>

            <!-- STEAK -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1544025162-d76694265947?w=400">

                <h3>Steak</h3>

                <p>$15</p>

                <a href="home.php?add=1&section=meals&name=Steak&price=15">
                    Add To Cart
                </a>

            </div>

            <!-- DOUBLE BURGER -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?w=400">

                <h3>Double Burger</h3>

                <p>$10</p>

                <a href="home.php?add=1&section=meals&name=DoubleBurger&price=10">
                    Add To Cart
                </a>

            </div>

            <!-- FRIED CHICKEN -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1606755962773-d324e0a13086?w=400">

                <h3>Fried Chicken</h3>

                <p>$9</p>

                <a href="home.php?add=1&section=meals&name=FriedChicken&price=9">
                    Add To Cart
                </a>

            </div>

        </div>

        <?php } ?>

        <!-- DRINKS -->

        <?php if($section == "drinks"){ ?>

        <div class="grid">

            <!-- COLA -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1622483767028-3f66f32aef97?w=400">

                <h3>Cola</h3>

                <p>$2</p>

                <a href="home.php?add=1&section=drinks&name=Cola&price=2">
                    Add To Cart
                </a>

            </div>

            <!-- COFFEE -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?w=400">

                <h3>Coffee</h3>

                <p>$3</p>

                <a href="home.php?add=1&section=drinks&name=Coffee&price=3">
                    Add To Cart
                </a>

            </div>

            <!-- ORANGE JUICE -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1600271886742-f049cd5bba3f?w=400">

                <h3>Orange Juice</h3>

                <p>$4</p>

                <a href="home.php?add=1&section=drinks&name=OrangeJuice&price=4">
                    Add To Cart
                </a>

            </div>

            <!-- MOJITO -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?w=400">

                <h3>Mojito</h3>

                <p>$5</p>

                <a href="home.php?add=1&section=drinks&name=Mojito&price=5">
                    Add To Cart
                </a>

            </div>

            <!-- MILKSHAKE -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=400">

                <h3>Milkshake</h3>

                <p>$6</p>

                <a href="home.php?add=1&section=drinks&name=Milkshake&price=6">
                    Add To Cart
                </a>

            </div>

            <!-- LEMON JUICE -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1497534446932-c925b458314e?w=400">

                <h3>Lemon Juice</h3>

                <p>$4</p>

                <a href="home.php?add=1&section=drinks&name=LemonJuice&price=4">
                    Add To Cart
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

    <!-- CART -->

    <div class="cart">

        <h2>Your Cart 🛒</h2>

        <?php

        $total = 0;

        $result = mysqli_query($conn,
        "SELECT * FROM cart WHERE user_id='$user_id'");

        while($row = mysqli_fetch_assoc($result)){

        $total += $row['price'];

        ?>

        <div class="cart-item">

            <p>
                <?php echo $row['product_name']; ?>
            </p>

            <p>
                $<?php echo $row['price']; ?>
            </p>

            <a href="home.php?delete=<?php echo $row['id']; ?>&section=<?php echo $section; ?>">
                Remove
            </a>

        </div>

        <?php } ?>

        <hr>

        <h3>Total: $<?php echo $total; ?></h3>

    </div>

</div>

</body>
</html>