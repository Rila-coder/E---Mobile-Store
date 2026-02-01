<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="./CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="header">
        <div class="head-content">
            <div class="heading">
                <h1><a href="index.php">E-Mobile</a></h1>
                <a href="add-to-cart.php"><i class="fas fa-shopping-cart cart-icon"><div class="count-icon"><p><?php echo isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : '0'; ?></p></div></i></a>
                <a href="admin.php"><i class="fas fa-cogs"></i></a>
            </div>
        </div>
    </div>
    <div class="navbar">
        <div class="nav-content">
            <ul>
                <li><a href="mobiles-product.php">Mobiles</a></li>
                <li><a href="mobileCharges-product.php">Charger</a></li>
                <li><a href="phoneCovers-product.php">Covers</a></li>
                <li><a href="earBuds-product.php">Earbuds</a></li>
                <li><a href="powerBank-product.php">Power</a></li>
            </ul>
        </div>
    </div>

    <?php
        $server_name = "localhost";
        $server_user_name = "root";
        $server_password = "";
        $db_name = "e_mobile_system";

        $conn = new mysqli($server_name, $server_user_name, $server_password, $db_name);

        if(!$conn){
            die("Database connection failed: " . mysqli_connect_error());
        }

        $sql_user = "SELECT * FROM sign_in_details";
        $result_user = mysqli_query($conn, $sql_user);
        if (!$result_user) {
            die("Query failed: " . mysqli_error($conn));
        }
        $row_user = mysqli_fetch_assoc($result_user);

        if(isset($_POST['addtocart-added-details-offer'])){
            $product_id = $_POST['product-id'];
            $sql = "SELECT * FROM products_table WHERE product_id = $product_id";
            $result = mysqli_query($conn, $sql);
    ?>
    <div class="product-inform">
        <?php
            if($result && mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo '<div class="product-details-inform">
                            <div class="product-photo-and-sub-photo">
                                <div class="product-main-photo">
                                    <img src="upload/' . $row['product_main_photo'] . '"
                                        alt="">
                                </div>
                                <div class="product-sub-photos">
                                    <div class="img-div">
                                        <img src="upload/' . $row['product_main_photo'] . '"
                                            alt="">
                                    </div>
                                    <div class="img-div">
                                        <img src="upload/' . $row['additional_img1'] . '"
                                            alt="Not Available" onerror="this.style.display=\'none\'; this.parentElement.innerHTML = \'<p>Not available</p>\'">
                                    </div>
                                    <div class="img-div">
                                        <img src="upload/' . $row['additional_img2'] . '"
                                            alt="Not Available" onerror="this.style.display=\'none\'; this.parentElement.innerHTML = \'<p>Not available</p>\'">
                                    </div>
                                    <div class="img-div">
                                        <img src="upload/' . $row['additional_img3'] . '"
                                            alt="Not Available" onerror="this.style.display=\'none\'; this.parentElement.innerHTML = \'<p>Not available</p>\'">
                                    </div>
                                </div>
                            </div>
                            <div class="product-specifiation">
                                <div class="product-name">
                                    <h3>' . $row['name'] . '</h3>
                                </div>
                                <div class="product-inform-price">
                                    <h3 style="text-decoration: line-through;">' . $row['price'] . '</h3>
                                    <h3 style="color: red;">' . $row['offer_price'] . '</h3>
                                </div>
                                <div class="product-details-specification">
                                    <p>
                                        ' . $row['details'] . '
                                    </p>
                                </div>
                                <div class="product-add-to-cart-option">
                                    <form action="add-to-cart.php" method="post">
                                        <input type="hidden" name="addtocart-id" value="' . $row['product_id'] . '">
                                        <input type="hidden" name="user-id" value="' . $row_user['id'] . '">
                                        <button type="submit" name="addtocart"><i class="fa-solid fa-cart-shopping"></i>Add to cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>';
                }
            }
        }
        ?>
    </div>

    <?php
        $server_name = "localhost";
        $server_user_name = "root";
        $server_password = "";
        $db_name = "e_mobile_system";

        $conn = new mysqli($server_name, $server_user_name, $server_password, $db_name);

        if(!$conn){
            die("Database connection failed: " . mysqli_connect_error());
        }

        $sql_user = "SELECT * FROM sign_in_details";
        $result_user = mysqli_query($conn, $sql_user);
        if (!$result_user) {
            die("Query failed: " . mysqli_error($conn));
        }
        $row_user = mysqli_fetch_assoc($result_user);

        if(isset($_POST['addtocart-added-details'])){
            $product_id = $_POST['product-id'];
            $sql = "SELECT * FROM products_table WHERE product_id = $product_id";
            $result = mysqli_query($conn, $sql);
    ?>
    <div class="product-inform">
        <?php
            if($result && mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo '<div class="product-details-inform">
                            <div class="product-photo-and-sub-photo">
                                <div class="product-main-photo">
                                    <img src="upload/' . $row['product_main_photo'] . '"
                                        alt="">
                                </div>
                                <div class="product-sub-photos">
                                    <div class="img-div">
                                        <img src="upload/' . $row['product_main_photo'] . '"
                                            alt="">
                                    </div>
                                    <div class="img-div">
                                        <img src="upload/' . $row['additional_img1'] . '"
                                            alt="Not Available" onerror="this.style.display=\'none\'; this.parentElement.innerHTML = \'<p>Not available</p>\'">
                                    </div>
                                    <div class="img-div">
                                        <img src="upload/' . $row['additional_img2'] . '"
                                            alt="Not Available" onerror="this.style.display=\'none\'; this.parentElement.innerHTML = \'<p>Not available</p>\'">
                                    </div>
                                    <div class="img-div">
                                        <img src="upload/' . $row['additional_img3'] . '"
                                            alt="Not Available" onerror="this.style.display=\'none\'; this.parentElement.innerHTML = \'<p>Not available</p>\'">
                                    </div>
                                </div>
                            </div>
                            <div class="product-specifiation">
                                <div class="product-name">
                                    <h3>' . $row['name'] . '</h3>
                                </div>
                                <div class="product-inform-price">
                                    <h3 style="color: red;">' . $row['price'] . '</h3>
                                </div>
                                <div class="product-details-specification">
                                    <p>
                                        ' . $row['details'] . '
                                    </p>
                                </div>
                                <div class="product-add-to-cart-option">
                                    <form action="add-to-cart.php" method="post">
                                        <input type="hidden" name="addtocart-id" value="' . $row['product_id'] . '">
                                        <input type="hidden" name="user-id" value="' . $row_user['id'] . '">
                                        <button type="submit" name="addtocart"><i class="fa-solid fa-cart-shopping"></i>Add to cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>';
                }
            }
        }
        ?>
    </div>

   


    <div class="footer" style="position: relative;">
        <div class="footer-details">
            <div class="company-name">
                <span>&copy; E-Mobile.... All rights reserved.</span>
            </div>
        </div>
    </div>

    <script src="./JS/script.js"></script>
    <script>
        product_img_change();
    </script>
</body>
</html>