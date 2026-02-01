<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Document</title>
</head>
<body>
    <div class="header">
        <div class="head-content">
            <div class="heading">
                <h1><a href="index.php">E-Mobile</a></h1>
                <a href="add-to-cart.php"><i class="fas fa-shopping-cart cart-icon"><div class="count-icon"><p><?php echo isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : '0'; ?></p></div></i></a>
                <div class="filter-icon">
                    <i class="fa-solid fa-filter fliter-icon-i" style="color: #ffffff;"></i>
                    <p>Filter</p>
                </div>
            </div>
        </div>
    </div>
    <div class="navbar">
        <div class="nav-content">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="aboutUs.php">About Us</a></li>
                <li><a href="contactUs.php">Contact Us</a></li>
                <li><a href="login.php">Sign In</a></li>
            </ul>
        </div>
    </div>
    <div class="search-bar">
        <div class="search">
            <i class="fa fa-search"></i>
            <input type="text" placeholder="Serach..." class="search-option">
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

        $sql = "SELECT p.*, c.type_name FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Mobile Covers'";
        $result = mysqli_query($conn, $sql);
    ?>
    
    <div class="mobiles-phone">
        <h1>Phone Covers</h1>
        <div class="products-box">
            <?php
                if($result && mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        echo '<div class="product-content pro-off">
                                <div class="products-img">
                                    <img src="upload/' . $row['product_main_photo'] . '" alt="">
                                </div>
                                <div class="products-brand" id="samsung">
                                    <h3>' . $row['brand'] . '</h3>
                                </div>
                                <div class="product-brand-details">
                                    <div class="products-name">
                                        <b>' . $row['name'] . '</b>
                                    </div>
                                    <div class="products-price-option">
                                        <span>Price</span>
                                        <p>' . $row['price'] . '</p>
                                    </div>
                                </div>
                                <form action="productDetails.php" id="form-submit" method="post">
                                    <input type="hidden" name="product-id" value="'.$row['product_id'].'">
                                    <input type="submit" name="addtocart-added-details" style="display: none;">
                                </form>
                            </div>';
                        }
                    }else{
                        echo "<p>No Product Found</p>";
                    }
            ?>
        </div>
    </div>

    <div class="filter-option">
        <div class="close-icon">
            <i class="fa-regular fa-rectangle-xmark close-icon-i" style="color: #000000;"></i>
        </div>
        <div class="filter-box">
            <div class="filter-details">
                <ul>
                    <li data-brand="Samsung">Samsung Phone Covers</li>
                    <li data-brand="Apple">Apple Phone Covers</li>
                    <li data-brand="Redmi">Redmi Phone Covers</li>
                    <li data-brand="Vivo">Vivo Phone Covers</li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="footer" style="position: relative;">
        <div class="footer-details">
            <div class="company-name">
                <span>&copy; E-Mobile.... All rights reserved.</span>
            </div>
        </div>
        <div class="additional-details">
            <div class="shopping">
                <ul>
                    <h3>Shopping</h3>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="add-to-cart.php">Add To Cart</a></li>
                    <li><a href="aboutUs.php">About us</a></li>
                    <li><a href="admin.php">Admin</a></li>
                </ul>
                <div class="contact-icon">
                    <div class="icon-details">
                        <i class="fab fa-whatsapp"></i>
                        <span><a href="#">+94777755522</a></span>
                    </div>
                </div>
            </div>
            <div class="shopping">
                <ul>
                    <h3>Cart Items</h3>
                    <li><a href="mobiles-product.php">Mobile Phones</a></li>
                    <li><a href="earBuds-product.php">Ear Buds</a></li>
                    <li><a href="mobileCharges-product.php">Chargers</a></li>
                    <li><a href="phoneCovers-product.php">Phone Covers</a></li>
                </ul>
                <div class="contact-icon">
                    <div class="icon-details">
                        <i class="fab fa-facebook" style="color: rgb(0, 157, 255);"></i>
                        <span><a href="#">e-mobile-center</a></span>
                    </div>
                </div>
            </div>
            <div class="shopping">
                <ul>
                    <h3>Login Process</h3>
                    <li><a href="login.php">Sign In</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="login.php">Forget Password</a></li>
                    <li><a href="aboutUs.php">About Us</a></li>
                </ul>
                <div class="contact-icon">
                    <div class="icon-details">
                        <i class="fab fa-instagram" style="color: #ff002f;"></i>
                        <span><a href="#">e-mobile-center</a></span>
                    </div>
                </div>
            </div>
            <div class="shopping">
                <ul>
                    <h3>Contact And Feedback</h3>
                    <li><a href="contactUs.php">Contact us</a></li>
                    <li>+1199554400</li>
                    <li>emobile@gmail.com</li>
                    <li><a href="index.php">E-Mobile</a></li>
                </ul>
                <div class="contact-icon">
                    <div class="icon-details">
                        <i class="fab fa-twitter" style="color: #1DA1F2;"></i>
                        <span><a href="#">e-mobile@twitter</a></span>
                    </div>
                </div>
            </div>
            <div class="shopping feedback">
                <div class="message">
                    <form action="customer-details.php" method="post">
                        <input type="text" placeholder="Name" required name="name">
                        <input type="email" placeholder="E mail" required name="email">
                        <input type="number" placeholder="Phone Number" required name="number">
                        <textarea name="feedback" id="" required placeholder="Feed Back..."></textarea>
                        <input type="submit" name="feedback-submit" value="Send">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="./JS/script.js"></script>
    <script>
          fliter_display();
          fliter_option_mobiles();
          search_engine_option();
          offer_rate_functions();
    </script>
</body>
</html>