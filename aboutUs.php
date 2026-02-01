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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+SA:wght@100..400&display=swap" rel="stylesheet">
    <title>Document</title>
</head>
<body class="about-us-page">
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
                <li><a href="index.php">Home</a></li>
                <li><a href="contactUs.php">Contact Us</a></li>
                <li><a href="index.php#offers-products-dis">Products</a></li>
                <li><a href="login.php">Sign In</a></li>
            </ul>
        </div>
    </div>
    <div class="about-content-header-div">
        <div class="about-content-div">
            <div class="middle-heading">
                <h1>Get to know us</h1>
            </div>
        </div>
        <div class="about-main-content">
            <div class="about-content">
                <div class="about-details">
                    <div class="about-details-icon">
                        <i class="fas fa-people-carry" style="font-size: 48px; color: white;"></i>
                    </div>
                    <div class="aboutus-icon-heading">
                        <h3>Leader Ship</h3>
                    </div>
                    <div class="about-us-details-content">
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fuga nam sed omnis architecto incidunt quam veritatis illo delectus harum! Magnam!</p>
                    </div>
                </div>

                <div class="about-details">
                    <div class="about-details-icon">
                        <i class="fas fa-chart-line" style="font-size: 48px; color: white;"></i>
                    </div>
                    <div class="aboutus-icon-heading">
                        <h3>Careers</h3>
                    </div>
                    <div class="about-us-details-content">
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fuga nam sed omnis architecto incidunt quam veritatis illo delectus harum! Magnam!</p>
                    </div>
                </div>

                <div class="about-details">
                    <div class="about-details-icon">
                        <i class="fas fa-handshake" style="font-size: 48px; color: white;"></i>
                    </div>
                    <div class="aboutus-icon-heading">
                        <h3>PartnerShips</h3>
                    </div>
                    <div class="about-us-details-content">
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fuga nam sed omnis architecto incidunt quam veritatis illo delectus harum! Magnam!</p>
                    </div>
                </div>

                <div class="about-details">
                    <div class="about-details-icon">
                        <i class="fas fa-newspaper" style="font-size: 48px; color: white;"></i>
                    </div>
                    <div class="aboutus-icon-heading">
                        <h3>Press</h3>
                    </div>
                    <div class="about-us-details-content">
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fuga nam sed omnis architecto incidunt quam veritatis illo delectus harum! Magnam!</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="our-service">
            <div class="our-service-heading">
                <h2>Our Service And Special</h2>
            </div>
            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quisquam doloribus, ipsam voluptatibus distinctio molestiae dolore perspiciatis iste iusto quia fugiat cupiditate voluptatem explicabo corrupti minima animi suscipit pariatur ullam saepe cumque. Labore explicabo veritatis beatae nesciunt esse consequuntur itaque, cumque ea quod aliquid optio laboriosam incidunt repellat rerum cupiditate doloremque adipisci accusamus. Possimus iste sit suscipit cum soluta? Fuga nulla, at molestiae cum neque quos incidunt, alias in consequuntur quidem exercitationem, error dolore aspernatur assumenda?</p>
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
                        <li><a href="index.html">Home</a></li>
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
</body>
</html>