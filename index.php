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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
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
        <div class="filter-content-div">
            <i class="fa-solid fa-filter fliter-icon-i" style="color: #ffffff;"></i>
        </div>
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
        $sql = "SELECT * FROM offer_photo_table";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

    ?>
    <div class="main-back-photo">
        <div class="slider-frame">
            <div class="slide-images">
                <div class="img-container">
                    <?php if (!empty($row['img1'])): ?>
                        <img src="upload/<?php echo $row['img1']; ?>" alt="Current Photo">
                    <?php endif; ?>
                </div>
                <div class="img-container">
                    <?php if (!empty($row['img2'])): ?>
                        <img src="upload/<?php echo $row['img2']; ?>" alt="Current Photo">
                    <?php endif; ?>
                </div>
                <div class="img-container">
                    <?php if (!empty($row['img3'])): ?>
                        <img src="upload/<?php echo $row['img3']; ?>" alt="Current Photo">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container-body container-media">
        <div class="swiper card-wrapper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <a href="mobiles-product.php" class="card-link">
                        <img src="https://i.ytimg.com/vi/UmrE57KLAhM/maxresdefault.jpg" alt="card img" class="card-img">
                        <span class="img-name">Mobile Phones</span>
                    </a>
                </div>

                <div class="swiper-slide">
                    <a href="mobileCharges-product.php" class="card-link">
                        <img src="https://th.bing.com/th/id/OIP.z8EnL9nnSyWM8eoJpUloxgHaHa?rs=1&pid=ImgDetMain"
                            alt="card img" class="card-img">
                        <span class="img-name">Mobile Chargers</span>
                    </a>
                </div>

                <div class="swiper-slide">
                    <a href="phoneCovers-product.php" class="card-link">
                        <img src="https://th.bing.com/th/id/OIP.6zK7VxDpR7OGVt26QwZINQAAAA?rs=1&pid=ImgDetMain"
                            alt="card img" class="card-img">
                        <span class="img-name">Phone Covers</span>
                    </a>
                </div>

                <div class="swiper-slide">
                    <a href="earBuds-product.php" class="card-link">
                        <img src="https://th.bing.com/th/id/OIP.rwr4NiRQU9hjxcUlPFDUtgHaHa?rs=1&pid=ImgDetMain"
                            alt="card img" class="card-img">
                        <span class="img-name">Ear Buds</span>
                    </a>
                </div>

                <div class="swiper-slide">
                    <a href="powerBank-product.php" class="card-link">
                        <img src="https://i.pinimg.com/originals/53/01/dc/5301dccf288ad1825e7794417e6feab3.jpg"
                            alt="card img" class="card-img">
                        <span class="img-name">Power Banks</span>
                    </a>
                </div>
            </div>

            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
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

        $sql_offer = "SELECT p.*, c.type_name FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Offer Products'";
        $result_offer = mysqli_query($conn, $sql_offer);
    ?>
    <div class="offers-products" id="offers-products-dis">
        <h1 class="product-heading">Current Offer Products</h1>
        <div class="products-offer">
            <?php
                if($result_offer && mysqli_num_rows($result_offer) > 0){
                    while($row = mysqli_fetch_assoc($result_offer)){
                        echo '<div class="pro-off">
                                <div class="offer-percentage">
                                    <p class="product-offer-percentage">5%</p>
                                </div>
                                <div class="off-img">
                                    <img src="upload/' . $row['product_main_photo'] . '" alt="">
                                </div>
                                <div class="offer-details">
                                    <div class="offer-name">
                                        <p>' . $row['name'] . '</p>
                                    </div>
                                    <div class="off-price">
                                        <span>Price</span>
                                        <p class="product-price">' . $row['price'] . '</p>
                                        <b class="product-offer-price">' . $row['offer_price'] . '</b>
                                    </div>
                                </div>
                                <form action="productDetails.php" id="form-submit" method="post">
                                    <input type="hidden" value="'.$row['product_id'].'" name="product-id">
                                    <input type="submit" name="addtocart-added-details-offer" style="display: none;">
                                </form>
                            </div>';
                    }
                }else{
                    echo "<p>No Product Found</p>";
                }
            ?>
        </div>
    </div>

    <div class="filter-option filter-meadia" style="position: fixed; z-index: 699;">
        <div class="close-icon">
            <i class="fa-regular fa-rectangle-xmark close-icon-i" style="color: #000000;"></i>
        </div>
        <div class="filter-box">
            <div class="filter-details">
                <ul>
                    <a href="mobiles-product.php"><li>Mobile Phones</li></a>
                    <a href="mobileCharges-product.php"><li>Mobile Charges</li></a>
                    <a href="phoneCovers-product.php"><li>Phone Covers</li></a>
                    <a href="earBuds-product.php"><li>Earbuds</li></a>
                    <a href="powerBank-product.php"><li>PowerBanks</li></a>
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
                        <h3>Send Feed Back</h3>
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

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="./JS/script.js"></script>
    <script>
        fliter_option_home();
        fliter_display();
        offer_rate_functions();
    </script>
</body>

</html>