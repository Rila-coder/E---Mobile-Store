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
                <a href="add-to-cart.php"><i class="fas fa-shopping-cart cart-icon"><div class="count-icon" id="count-icon"><p><?php echo isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : 0; ?></p></div></i></a>
                <a href="admin.php"><i class="fas fa-cogs"></i></a>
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


    <?php
        $server_name = "localhost";
        $server_user_name = "root";
        $server_password = "";
        $db_name = "e_mobile_system";

        $conn = new mysqli($server_name, $server_user_name, $server_password, $db_name);

        if(!$conn){
            die("Database connection failed: " . mysqli_connect_error());
        }

        if (!isset($_SESSION['user_id'])){
            echo "<script>alert('Please log in to add products to the cart.'); window.location.href = 'login.php';</script>";
            exit;
        }

        $user_id = $_SESSION['user_id'];


        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $sql_cart_count = "SELECT COUNT(*) AS cart_count FROM add_to_cart_table WHERE user_id = $user_id";
            $result_cart_count = mysqli_query($conn, $sql_cart_count);
        
            if ($result_cart_count) {
                $row = mysqli_fetch_assoc($result_cart_count);
                $_SESSION['cart_count'] = $row['cart_count']; 
            }
        }

        if(isset($_POST['delete-btn-addtocart'])){
            $addtocart_delete_id = $_POST['addtocart-id'];
            $sql_delete = "DELETE FROM add_to_cart_table WHERE addtocart_id = $addtocart_delete_id";
            $result_delete = mysqli_query($conn, $sql_delete);

            if($result_delete){
                $sql_cart_count = "SELECT COUNT(*) AS cart_count FROM add_to_cart_table WHERE user_id = $user_id";
                $result_cart_count = mysqli_query($conn, $sql_cart_count);
                $row = mysqli_fetch_assoc($result_cart_count);
                $_SESSION['cart_count'] = $row['cart_count'];

                echo "<script>alert('Add to cart Details Deleted'); window.location.href = 'add-to-cart.php';</script>";
            }else{
                echo "<script>alert('Add to cart Details Not Deleted'); window.location.href = '../admin.php';</script>";
            }
        }


        if(isset($_POST['addtocart'])){
            $addtocart_id = $_POST['addtocart-id'];

            $sql_check = "SELECT * FROM add_to_cart_table WHERE user_id = $user_id AND products_id = $addtocart_id";
            $result_check = mysqli_query($conn, $sql_check);

            if(mysqli_num_rows($result_check)){
                echo "<script>alert('This Product Already Exite Into Add to cart!'); window.location.href = 'add-to-cart.php';</script>";
            }else{
                $sql_select = "INSERT INTO add_to_cart_table (user_id, products_id) VALUES ($user_id, $addtocart_id)";
                $result_select = mysqli_query($conn, $sql_select);
                if($result_select){
                    $sql_cart_count = "SELECT COUNT(*) AS cart_count FROM add_to_cart_table WHERE user_id = $user_id";
                    $result_cart_count = mysqli_query($conn, $sql_cart_count);
                    $row = mysqli_fetch_assoc($result_cart_count);
                    $_SESSION['cart_count'] = $row['cart_count'];

                    echo "<script>alert('Product added to cart successfully'); window.location.href = 'index.php';</script>";
                }else{
                    echo "<script>alert('Failed to add product to cart. Please try again.'); window.location.href = 'index.php';</script>";
                }
                }
        } 

        $sql = "SELECT * FROM products_table JOIN add_to_cart_table ON products_table.product_id = add_to_cart_table.products_id 
        WHERE add_to_cart_table.user_id = $user_id";
        $result = mysqli_query($conn, $sql);
    ?>
    <div class="add-to-cart-header">
        <div class="add-to-cart-products">
            <?php
                if($result && mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        echo '<div class="add-to-cart-items">
                                <div class="add-to-cart-delete-icon">
                                    <form action="add-to-cart.php" method="post">
                                        <input type="hidden" name="addtocart-id" value="' . $row['addtocart_id'] . '">
                                        <button type="submit" name = "delete-btn-addtocart" style="background-color: transparent; border:none; font-size: 1.1em;">
                                            <i class="fa-regular fa-rectangle-xmark close-icon-i" style="color: #000000;"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="select-tick-item">
                                    <input type="checkbox" class="product-checkbox" data-price="' . $row['price'] . '">
                                </div>
                                <div class="add-to-cart-item-photo">
                                    <img src="upload/' . $row['product_main_photo'] . '" alt="">
                                </div>
                                <div class="add-to-cart-item-describtion">
                                    <h3>Describtion</h3>
                                    <p>' . $row['brand'] . '</p>
                                    <p>' . $row['name'] . '</p>
                                </div>
                                <div class="add-to-cart-price-range">
                                    <h3>Price</h3>
                                    <input type="number" value="1" class="quantity" style="width:30px;" min="1" data-price="' . $row['price'] . '">
                                    <p id="priceDisplay">' . $row['price'] . '</p>
                                </div>
                            </div>';
                        }
                    }else{
                        echo "<p>No items in your cart.</p>";
                    }
            ?>

        </div>
    </div>

    <div class="total-price-div">
        <div class="total-price-and-checkout">
            <div class="total-price-name">
                <h2>Total Price</h2>
            </div>
            <div class="total-price-add-to-cart">
                <h2>Rs : <span id="total-price">0.00</span></h2>
            </div>
            <div class="chekout-button">
                <a href=""><button>Check Out</button></a>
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

    <script src="./JS/script.js"></script>
    <script>
        product_totalprice_count();
    </script>
</body>
</html>