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
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+SA:wght@100..400&display=swap" rel="stylesheet">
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
                <li><a href="index.php">Home</a></li>
                <li><a href="aboutUs.php">About Us</a></li>
                <li><a href="index.php#offers-products-dis">Products</a></li>
                <li><a href="login.php">Sign In</a></li>
            </ul>
        </div>
    </div>

    <div class="upon-main-div">
        <div class="upon-heading-div">
            <h1>Get tn touch</h1>
        </div>
        <div class="contact-us-shorts">
            <div class="contact-us-details">
                <div class="contactus-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="contact-us-icon-heading">
                    <h2>Address</h2>
                </div>
                <div class="contact-us-short-details">
                    <p>Location/. NO-11B Fussel’s <br>
                       lane complex,<br>
                       Colombo-06,<br>
                       Wellawatta,<br> 
                       Western Province <br>
                       00600 · 1.1 km
                    </p>
                </div>
            </div>

            <div class="contact-us-details">
                <div class="contactus-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div class="contact-us-icon-heading">
                    <h2>Phone</h2>
                </div>
                <div class="contact-us-short-details">
                    <p><strong>Whats App Number</strong><br>
                        +94777755522 <br>
                        <strong>Phone Number</strong><br>
                        +1199554400 <br>
                        <strong>Chair Man Number</strong><br>
                        +94712365783 <br>
                    </p>
                </div>
            </div>

            <div class="contact-us-details">
                <div class="contactus-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="contact-us-icon-heading">
                    <h2>Email and Facebook</h2>
                </div>
                <div class="contact-us-short-details">
                    <p><strong>Email Address</strong><br>
                        emobile@gmail.com <br>
                        <strong>Twitter</strong><br>
                        e-mobile@twitter <br>
                        <strong>Facbook & Instagram</strong><br>
                        e-mobile-center <br>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="message-us-div">
        <div class="contact-us-message-div">
            <div class="message-paragrap">
                <div class="message-us-heading">
                    <h1>Message Us</h1> 
                </div>
                <div class="message-us-p">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium deleniti, inventore vel ipsa vero dignissimos eveniet, obcaecati vitae sed eligendi quae in? Numquam delectus unde cum aspernatur suscipit consectetur adipisci.</p>
                </div>
                <div class="message-us-photo">
                    <img src="https://th.bing.com/th/id/OIP.uFpYoC47MqHCCAT4hPzL6gHaF7?rs=1&pid=ImgDetMain" alt="">
                </div>
                <div class="message-us-photo-details">
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt fugit officiis odit. Incidunt perspiciatis iste, maxime officia saepe harum voluptatibus quo. Numquam eius dolorum rem iusto quo, quasi exercitationem debitis!</p>
                </div>
            </div>

            <div class="contact-message-div">
                <h1>Send Message or Enquery</h1>
                <form action="customer-details.php" method="post" class="contact-form">
                    <label for="">Name : </label>
                    <input type="text" placeholder="Name" required name="name">
                    <label for="">E-Mail : </label>
                    <input type="email" placeholder="Email" required name="email">
                    <label for="">Comment or Enquery : </label>
                    <textarea name="comment" id="" placeholder="Comment.." required></textarea>
                    <input type="submit" value="Send" name="enquery-submit">
                </form>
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
</body>
</html>