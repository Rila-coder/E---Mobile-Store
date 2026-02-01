<?php
    session_start();
    if (!isset($_SESSION['admin_id'])){
        echo "<script>alert('Please log in to admin.'); window.location.href = 'admin-login.php';</script>";
        exit;
    }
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

<body>
    <div class="header">
        <div class="head-content">
            <div class="heading">
                <h1><a href="index.php">E-Mobile</a></h1>
                <a href="admin-login.php"><i class="fa-solid fa-right-to-bracket"></i></a>
                <i class="fa-solid fa-filter fliter-icon-i" style="color: #ffffff;"></i>
            </div>
        </div>
    </div>

    <div class="admin-name-div">
        <h1>Our Admin Panel For Office Use</h1>
    </div>

    <div class="admin-photo-slider">
        <div class="admin-photo">
            <img src="https://eurotronic.net.pl/wp-content/uploads/2022/03/emobile_v6-1.png" alt="">
        </div>
    </div>

    <div class="main-admin-select-box">
        <div class="admin-select-inner-box">
            <h2>Products Add, Update and Delete</h2>
            <div class="inner-box-content">
                <ul>
                    <a class="offer-photos-li"><li>Offer Photos</li></a>
                    <a class="current-offer-product-li"><li>Current offer Products</li></a>
                    <a class="mobile-phones-li"><li>Mobile Phones</li></a>
                    <a class="mobile-chrage-li"><li>Mobile Chargers</li></a>
                    <a class="back-covers-li"><li>Back Covers</li></a>
                    <a class="earbds-li"><li>Earbuds</li></a>
                    <a class="powerbank-li"><li>Power Bank</li></a>
                </ul>
            </div>
        </div>

        <div class="customer-view-option">
            <div class="admin-select-review-box">
                <i class="fa-regular fa-rectangle-xmark close-icon-form close-view-details" style="color: #000000;"></i>
                <h2>Customer's Review</h2>
                <div class="inner-box-content">
                    <ul>
                        <a class="customer-feedback-li"><li>Feed Back</li></a>
                        <a class="customer-enquery-li"><li>Enquery Or Message</li></a>
                    </ul>
                </div>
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
            $sql_offer_front_photo = "SELECT * FROM offer_photo_table";
            $result_offer_front_photo = mysqli_query($conn, $sql_offer_front_photo);
            $row_offer_front_photo = mysqli_fetch_assoc($result_offer_front_photo);

        ?>
        <div class="offer-photos-add-form offer-front-photo-form">
            <div class="offer-photo-form offer-photo-add-form">
                <i class="fa-regular fa-rectangle-xmark close-icon-form" style="color: #000000;"></i>
                <h1>Add Offer Photo For Front Page</h1>
                <div class="forms">
                    <form action="./Products php/offer-photo.php" method="post" class="form-photo-cata" enctype="multipart/form-data">
                        <div class="form-category">
                            <div class="form-cont">
                                <label for="">Front Offer Photo 1:-</label>
                                <input type="file" name="front-file-1" class="file-cata">
                            </div>
                            <div class="images-front">
                            <?php if (!empty($row_offer_front_photo['img1'])): ?>
                                <img src="upload/<?php echo $row_offer_front_photo['img1']; ?>" alt="Current Product Photo">
                                <p style="color: green; margin-left:10px; ">Current Photo 1</p>
                            <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-category">
                            <div class="form-cont">
                                <label for="">Front Offer Photo 2:-</label>
                                <input type="file" name="front-file-2" class="file-cata">
                            </div>
                            <div class="images-front">
                                <?php if (!empty($row_offer_front_photo['img2'])): ?>
                                    <img src="upload/<?php echo $row_offer_front_photo['img2']; ?>" alt="Current Product Photo">
                                    <p style="color: green; margin-left:10px; ">Current Photo 2</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-category">
                            <div class="form-cont">
                                <label for="">Front Offer Photo 3:-</label>
                                <input type="file" name="front-file-3" class="file-cata">
                            </div>
                            <div class="images-front">
                                <?php if (!empty($row_offer_front_photo['img3'])): ?>
                                    <img src="upload/<?php echo $row_offer_front_photo['img3']; ?>" alt="Current Product Photo">
                                    <p style="color: green; margin-left:10px; ">Current Photo 3</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <input type="submit" name="offer-main-photo-submit" value="Change">
                    </form>
                </div>
            </div>
        </div>

        <div class="offer-photos-add-form current-offer-product-form">
            <div class="offer-photo-form">
                <i class="fa-regular fa-rectangle-xmark close-icon-form" style="color: #000000;"></i>
                <h1>Add Current Offer Products</h1>
                <form action="./Products php/current_offer_products.php" method="post" enctype="multipart/form-data">
                <div class="product-Type">
                    <select name="product-type-value" id="" required>
                        <option value="">Select Categary</option>
                        <option value="6">Offer Products</option>
                    </select>
                </div>
                    <label for="">Product Photo :-</label>
                    <input type="file" name="photo" required>
                    <div class="additional-photos">
                        <p>Additional Photos <span>&#8595;</span></p>
                        <div class="photos-additional">
                            <label for="">Image 1</label>
                            <input type="file" name="img1">
                            <label for="">Image 2</label>
                            <input type="file" name="img2">
                            <label for="">Image 3</label>
                            <input type="file" name="img3">
                        </div>
                    </div>
                    <label for="">Product Brand :-</label>
                    <input type="text" name="brand-name" required>
                    <label for="">Product Name :-</label>
                    <input type="text" name="product-name" required>
                    <label for="">Product Price :-</label>
                    <input type="number" name="current-price" required>
                    <label for="">Product Offer Price :-</label>
                    <input type="number" name="offer-price" required>
                    <label for="">Product Details :-</label>
                    <textarea name="product-details" id="" placeholder="Enter the details" required></textarea>
                    <input type="submit" name="offer-product-submit" value="Add">
                </form>
            </div>
        </div>

        <div class="offer-photos-add-form mobile-product-form">
            <div class="offer-photo-form">
                <i class="fa-regular fa-rectangle-xmark close-icon-form" style="color: #000000;"></i>
                <h1>Add Mobile Phones</h1>
                <form action="./Products php/mobiles.php" method="post" enctype="multipart/form-data">
                    <div class="product-Type">
                        <select name="product-type-value" id="" required>
                            <option value="">Select Categary</option>
                            <option value="1">Mobile Phone</option>
                        </select>
                    </div>
                    <label for="">Product Photo :-</label>
                    <input type="file" name="photo" required>
                    <div class="additional-photos">
                        <p>Additional Photos <span>&#8595;</span></p>
                        <div class="photos-additional">
                            <label for="">Image 1</label>
                            <input type="file" name="img1">
                            <label for="">Image 2</label>
                            <input type="file" name="img2">
                            <label for="">Image 3</label>
                            <input type="file" name="img3">
                        </div>
                    </div>
                    <label for="">Product Brand :-</label>
                    <input type="text" name="brand-name" required>
                    <label for="">Product Name :-</label>
                    <input type="text" name="product-name" required>
                    <label for="">Product Price :-</label>
                    <input type="number" name="current-price" required>
                    <label for="">Product Details :-</label>
                    <textarea name="product-details" id="" placeholder="Enter the details" required></textarea>
                    <input type="submit" name="product-submit" value="Add">
                </form>
            </div>
        </div>

        <div class="offer-photos-add-form mobile-chrager-product-form">
            <div class="offer-photo-form">
                <i class="fa-regular fa-rectangle-xmark close-icon-form" style="color: #000000;"></i>
                <h1>Add Mobile Charges</h1>
                <form action="./Products php/mobile_Chargers.php" method="post" enctype="multipart/form-data">
                    <div class="product-Type">
                        <select name="product-type-value" id="" required>
                            <option value="">Select Categary</option>
                            <option value="2">Mobile Chargers</option>
                        </select>
                    </div>
                    <label for="">Product Photo :-</label>
                    <input type="file" name="photo" required>
                    <div class="additional-photos">
                        <p>Additional Photos <span>&#8595;</span></p>
                        <div class="photos-additional">
                            <label for="">Image 1</label>
                            <input type="file" name="img1">
                            <label for="">Image 2</label>
                            <input type="file" name="img2">
                            <label for="">Image 3</label>
                            <input type="file" name="img3">
                        </div>
                    </div>
                    <label for="">Product Brand :-</label>
                    <input type="text" name="brand-name" required>
                    <label for="">Product Name :-</label>
                    <input type="text" name="product-name" required>
                    <label for="">Product Price :-</label>
                    <input type="number" name="current-price" required>
                    <label for="">Product Details :-</label>
                    <textarea name="product-details" id="" placeholder="Enter the details" required></textarea>
                    <input type="submit" name="product-submit" value="Add">
                </form>
            </div>
        </div>

        <div class="offer-photos-add-form backcovers-form">
            <div class="offer-photo-form">
                <i class="fa-regular fa-rectangle-xmark close-icon-form" style="color: #000000;"></i>
                <h1>Add Mobile Phone Covers</h1>
                <form action="./Products php/backcovers.php" method="post" enctype="multipart/form-data">
                    <div class="product-Type">
                        <select name="product-type-value" id="" required>
                            <option value="">Select Categary</option>
                            <option value="3">Mobile Covers</option>
                        </select>
                    </div>
                    <label for="">Product Photo :-</label>
                    <input type="file" name="photo" required>
                    <div class="additional-photos">
                        <p>Additional Photos <span>&#8595;</span></p>
                        <div class="photos-additional">
                            <label for="">Image 1</label>
                            <input type="file" name="img1">
                            <label for="">Image 2</label>
                            <input type="file" name="img2">
                            <label for="">Image 3</label>
                            <input type="file" name="img3">
                        </div>
                    </div>
                    <label for="">Product Brand :-</label>
                    <input type="text" name="brand-name" required>
                    <label for="">Product Name :-</label>
                    <input type="text" name="product-name" required>
                    <label for="">Product Price :-</label>
                    <input type="number" name="current-price" required>
                    <label for="">Product Details :-</label>
                    <textarea name="product-details" id="" placeholder="Enter the details" required></textarea>
                    <input type="submit" name="product-submit" value="Add">
                </form>
            </div>
        </div>

        <div class="offer-photos-add-form earbuds-product-form">
            <div class="offer-photo-form">
                <i class="fa-regular fa-rectangle-xmark close-icon-form" style="color: #000000;"></i>
                <h1>Add Earbuds</h1>
                <form action="./Products php/earBuds.php" method="post" enctype="multipart/form-data">
                    <div class="product-Type">
                        <select name="product-type-value" id="" required>
                            <option value="">Select Categary</option>
                            <option value="4">Earbuds</option>
                        </select>
                    </div>
                    <label for="">Product Photo :-</label>
                    <input type="file" name="photo" required>
                    <div class="additional-photos">
                        <p>Additional Photos <span>&#8595;</span></p>
                        <div class="photos-additional">
                            <label for="">Image 1</label>
                            <input type="file" name="img1">
                            <label for="">Image 2</label>
                            <input type="file" name="img2">
                            <label for="">Image 3</label>
                            <input type="file" name="img3">
                        </div>
                    </div>
                    <label for="">Product Brand :-</label>
                    <input type="text" name="brand-name" required>
                    <label for="">Product Name :-</label>
                    <input type="text" name="product-name" required>
                    <label for="">Product Price :-</label>
                    <input type="number" name="current-price" required>
                    <label for="">Product Details :-</label>
                    <textarea name="product-details" id="" placeholder="Enter the details" required></textarea>
                    <input type="submit" name="product-submit" value="Add">
                </form>
            </div>
        </div>

        <div class="offer-photos-add-form powerbank-product-form">
            <div class="offer-photo-form">
                <i class="fa-regular fa-rectangle-xmark close-icon-form" style="color: #000000;"></i>
                <h1>Add PowerBanks</h1>
                <form action="./Products php/powerbank.php" method="post" enctype="multipart/form-data">
                    <div class="product-Type">
                        <select name="product-type-value" id="" required>
                            <option value="">Select Categary</option>
                            <option value="5">Power Bank</option>
                        </select>
                    </div>
                    <label for="">Product Photo :-</label>
                    <input type="file" name="photo" required>
                    <div class="additional-photos">
                        <p>Additional Photos <span>&#8595;</span></p>
                        <div class="photos-additional">
                            <label for="">Image 1</label>
                            <input type="file" name="img1">
                            <label for="">Image 2</label>
                            <input type="file" name="img2">
                            <label for="">Image 3</label>
                            <input type="file" name="img3">
                        </div>
                    </div>
                    <label for="">Product Brand :-</label>
                    <input type="text" name="brand-name" required>
                    <label for="">Product Name :-</label>
                    <input type="text" name="product-name" required>
                    <label for="">Product Price :-</label>
                    <input type="number" name="current-price" required>
                    <label for="">Product Details :-</label>
                    <textarea name="product-details" id="" placeholder="Enter the details" required></textarea>
                    <input type="submit" name="product-submit" value="Add">
                </form>
            </div>
        </div>
    </div>

    <div class="filter-option filter-for-admin">
        <div class="close-icon">
            <i class="fa-regular fa-rectangle-xmark close-icon-i" style="color: #000000;"></i>
        </div>
        <div class="filter-box">
            <div class="filter-details">
                <ul>
                    <li class="offer-photos-li">Offer Photos</li>
                    <li class="current-offer-product-li">Current offer Products</li>
                    <li class="mobile-phones-li">Mobile Phones</li>
                    <li class="mobile-chrage-li">Mobile Chargers</li>
                    <li class="back-covers-li">Back Covers</li>
                    <li class="earbds-li">Earbuds</li>
                    <li class="powerbank-li">Power Bank</li>
                    <li class="additional-view-details">Additional Details</li>
                </ul>
            </div>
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

        $sql_current_offer_product = "SELECT p.*, c.type_name FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Offer Products'";
        $result_current_offer_product = mysqli_query($conn, $sql_current_offer_product);
    ?>
    <div class="admin-add-products-div admin-offer-product-div">
        <h1>Current Offer Products</h1>
        <div class="admin-product-div">
            <?php
                if($result_current_offer_product && mysqli_num_rows($result_current_offer_product) > 0){
                    while($row = mysqli_fetch_assoc($result_current_offer_product)){
                        echo '<div class="admin-product-details">
                                <div class="admin-product-img">
                                    <img src="upload/' . $row['product_main_photo'] . '" alt="">
                                </div>
                                <div class="admin-products-brand">
                                    <h3>' . $row['brand'] . '</h3>
                                </div>
                                <div class="admin-product-brand-details">
                                    <div class="admin-products-name">
                                        <b>' . $row['name'] . '</b>
                                    </div>
                                    <div class="admin-products-price-option">
                                        <span>Price</span>
                                        <div class="product-offer-discount-and-price">
                                            <p class="cross-price">' . $row['price'] . '</p>
                                            <b>' . $row['offer_price'] . '</b>
                                        </div>
                                    </div>
                                </div>
                                <div class="operation-icon">
                                <div class="action-form">
                                        <form action="./Products php/current_offer_products.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="current-offer-product-delete-id">
                                            <button type="submit" name="delete-btn"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                    <div class="action-form">
                                        <form action="./Products php/current_offer_products.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="current-offer-product-update-id">
                                            <button type="submit" name="update-btn"><i class="fa-regular fa-pen-to-square"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>';
                    }
                }else{
                    echo "<p>No Product Found</p>";
                }
                ?>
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

        $sql_mobile_phone = "SELECT p.*, c.type_name FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Mobile Phones'";
        $result_mobile_phone = mysqli_query($conn, $sql_mobile_phone);
        ?>

        <div class="admin-add-products-div admin-mobile-phone-div">
            <h1>Mobile Phones</h1>
            <div class="admin-product-div">
                <?php
                if($result_mobile_phone && mysqli_num_rows($result_mobile_phone) > 0){
                    while($row = mysqli_fetch_assoc($result_mobile_phone)){
                        echo '<div class="admin-product-details">
                            <div class="admin-product-img">
                                <img src="upload/' . $row['product_main_photo'] . '" alt="">
                            </div>
                            <div class="admin-products-brand">
                                <h3>' . $row['brand'] . '</h3>
                            </div>
                            <div class="admin-product-brand-details">
                                <div class="admin-products-name">
                                    <b>' . $row['name'] . '</b>
                                </div>
                                <div class="admin-products-price-option">
                                    <span>Price</span>
                                    <p>' . $row['price'] . '</p>
                                </div>
                            </div>
                            <div class="operation-icon">
                               <div class="action-form">
                                    <form action="./Products php/mobiles.php" method="post">
                                        <input type="hidden" value="'.$row['product_id'].'" name="delete-id">
                                        <button type="submit" name="delete-btn"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                                <div class="action-form">
                                    <form action="./Products php/mobiles.php" method="post">
                                        <input type="hidden" value="'.$row['product_id'].'" name="update-id">
                                        <button type="submit" name="update-btn"><i class="fa-regular fa-pen-to-square"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo "<p>No Product Found</p>";
                }
                ?>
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

        $sql_mobile_charger = "SELECT p.*, c.type_name FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Mobile Chargers'";
        $result_mobile_charger = mysqli_query($conn, $sql_mobile_charger);
    ?>
    <div class="admin-add-products-div admin-mobile-charger-div">
        <h1>Mobile Phone Chargers</h1>
        <div class="admin-product-div">
            <?php
                if($result_mobile_charger && mysqli_num_rows($result_mobile_charger) > 0){
                    while($row = mysqli_fetch_assoc($result_mobile_charger)){
                        echo '<div class="admin-product-details">
                                <div class="admin-product-img">
                                    <img src="upload/' . $row['product_main_photo'] . '" alt="">
                                </div>
                                <div class="admin-products-brand">
                                    <h3>' . $row['brand'] . '</h3>
                                </div>
                                <div class="admin-product-brand-details">
                                    <div class="admin-products-name">
                                        <b>' . $row['name']. '</b>
                                    </div>
                                    <div class="admin-products-price-option">
                                        <span>Price</span>
                                        <p>' . $row['price'] . '</p>
                                    </div>
                                </div>
                                <div class="operation-icon">
                                    <div class="action-form">
                                        <form action="./Products php/mobile_Chargers.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="delete-id">
                                            <button type="submit" name="delete-btn"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                    <div class="action-form">
                                        <form action="./Products php/mobile_Chargers.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="update-id">
                                            <button type="submit" name="update-btn"><i class="fa-regular fa-pen-to-square"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>';
                            }
                        }else{
                            echo "<p>No Product Found</p>";
                        }
            ?>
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

        $sql_mobile_covers = "SELECT p.*, c.type_name FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Mobile Covers'";
        $result_mobile_covers = mysqli_query($conn, $sql_mobile_covers);
    ?>
    <div class="admin-add-products-div admin-mobile-covers-div">
        <h1>Mobile Phone Covers</h1>
        <div class="admin-product-div">
            <?php
                if($result_mobile_covers && mysqli_num_rows($result_mobile_covers) > 0){
                    while($row = mysqli_fetch_assoc($result_mobile_covers)){
                        echo '<div class="admin-product-details">
                                <div class="admin-product-img">
                                    <img src="upload/' . $row['product_main_photo'] . '" alt="">
                                </div>
                                <div class="admin-products-brand">
                                    <h3>' . $row['brand'] . '</h3>
                                </div>
                                <div class="admin-product-brand-details">
                                    <div class="admin-products-name">
                                        <b>' . $row['name'] . '</b>
                                    </div>
                                    <div class="admin-products-price-option">
                                        <span>Price</span>
                                        <p>' . $row['price'] . '</p>
                                    </div>
                                </div>
                                <div class="operation-icon">
                                <div class="action-form">
                                        <form action="./Products php/backcovers.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="delete-id">
                                            <button type="submit" name="delete-btn"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                    <div class="action-form">
                                        <form action="./Products php/backcovers.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="update-id">
                                            <button type="submit" name="update-btn"><i class="fa-regular fa-pen-to-square"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>';
                    }
                }else{
                    echo "<p>No Product Found</p>";
                }
            ?>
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

        $sql_earbuds = "SELECT p.*, c.type_name FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Earbuds'";
        $result_earbuds = mysqli_query($conn, $sql_earbuds);
    ?>
    <div class="admin-add-products-div admin-earbuds-div">
        <h1>Ear Buds</h1>
        <div class="admin-product-div">
            <?php
                if($result_earbuds && mysqli_num_rows($result_earbuds) > 0){
                    while($row = mysqli_fetch_assoc($result_earbuds)){
                        echo '<div class="admin-product-details">
                                <div class="admin-product-img">
                                    <img src="upload/' . $row['product_main_photo'] . '" alt="">
                                </div>
                                <div class="admin-products-brand">
                                    <h3>' . $row['brand'] . '</h3>
                                </div>
                                <div class="admin-product-brand-details">
                                    <div class="admin-products-name">
                                        <b>' . $row['name'] . '</b>
                                    </div>
                                    <div class="admin-products-price-option">
                                        <span>Price</span>
                                        <p>' . $row['price'] . '</p>
                                    </div>
                                </div>
                                <div class="operation-icon">
                                <div class="action-form">
                                        <form action="./Products php/earBuds.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="delete-id">
                                            <button type="submit" name="delete-btn"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                    <div class="action-form">
                                        <form action="./Products php/earBuds.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="update-id">
                                            <button type="submit" name="update-btn"><i class="fa-regular fa-pen-to-square"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>';
                        }
                    }else{
                        echo "<p>No Product Found</p>";
                    }
            ?>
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

       $sql_powerbank = "SELECT p.*, c.type_name FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Powerbanks'";
       $result_powerbank = mysqli_query($conn, $sql_powerbank);
    ?>
    <div class="admin-add-products-div admin-powerbank-div">
        <h1>PowerBanks</h1>
        <div class="admin-product-div">
            <?php
                if($result_powerbank && mysqli_num_rows($result_powerbank) > 0){
                    while($row = mysqli_fetch_assoc($result_powerbank)){
                        echo '<div class="admin-product-details">
                                <div class="admin-product-img">
                                    <img src="upload/' . $row['product_main_photo'] . '"
                                        alt="">
                                </div>
                                <div class="admin-products-brand">
                                    <h3>' . $row['brand'] . '</h3>
                                </div>
                                <div class="admin-product-brand-details">
                                    <div class="admin-products-name">
                                        <b>' . $row['name'] . '</b>
                                    </div>
                                    <div class="admin-products-price-option">
                                        <span>Price</span>
                                        <p>' . $row['price'] . '</p>
                                    </div>
                                </div>
                                <div class="operation-icon">
                                <div class="action-form">
                                        <form action="./Products php/powerbank.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="delete-id">
                                            <button type="submit" name="delete-btn"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                    <div class="action-form">
                                        <form action="./Products php/powerbank.php" method="post">
                                            <input type="hidden" value="'.$row['product_id'].'" name="update-id">
                                            <button type="submit" name="update-btn"><i class="fa-regular fa-pen-to-square"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>';
                    }
                }else{
                    echo "<p>No Product Found</p>";
                }
            ?>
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
        
        $sql_feedback = "SELECT * FROM feedback_table";
        $result_feedback = mysqli_query($conn, $sql_feedback);
    ?>
    <div class="cutomer-review-table">
        <div class="cutomer-view-point customer-feedback-point">
            <h1>Customer Feed Back View</h1>
            <table border="2">
                <thead>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Feed Back</th>
                    <th>Action</th>
                </thead>
                <tbody>
                <?php
                    if($result_feedback && mysqli_num_rows($result_feedback) > 0){
                        while($row = mysqli_fetch_assoc($result_feedback)){
                            echo '  <tr>
                                        <td>'.$row['name'].'</td>
                                        <td>'.$row['email'].'</td>
                                        <td>'.$row['number'].'</td>
                                        <td>'.$row['feedback'].'</td>
                                        <td>
                                            <form action="customer-details.php" method="POST">
                                                <input type="hidden" value="'.$row['feedback_id'].'" name="feedback-delete-id">
                                                <button name="feedback-delete">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                ';
                            }
                        }else{
                            echo "<tr><td colspan='5' style='color:red;'>No Feedback Found</td></tr>";
                        }
                ?>
                </tbody>
            </table>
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
            $sql_enquery = "SELECT * FROM enquery_table";
            $result_enquery = mysqli_query($conn, $sql_enquery);
        ?>
        <div class="cutomer-view-point customer-enquery-point">
            <h1>Customer Enquery Or Message View</h1>
            <table border="2">
                <thead>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Enquery</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    <?php
                        if($result_enquery && mysqli_num_rows($result_enquery) > 0){
                            while($row = mysqli_fetch_assoc($result_enquery)){
                                echo '<tr>
                                        <td>'.$row['name'].'</td>
                                        <td>'.$row['email'].'</td>
                                        <td>'.$row['enquery'].'</td>
                                        <td>
                                            <form action="customer-details.php" method="post">
                                                <input type="hidden" value="'.$row['enquery_id'].'" name="message-delete-id">
                                                <button name="message-delete">Delete</button>
                                            </form>
                                        </td>
                                    </tr>';
                                }
                            }else{
                                echo "<tr><td colspan='5' style='color:red;'>No Enquery or Comment Found</td></tr>";
                            }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="response-message"></div>

    <div class="footer" style="position: relative;">
        <div class="footer-details">
            <div class="company-name">
                <span>&copy; E-Mobile.... All rights reserved.</span>
            </div>
        </div>
    </div>

    <script src="./JS/script.js"></script>
    <script src="./JS/admin-display.js"></script>
    <script>
        fliter_display();
        add_products_form_details();
        additional_photos_form();
    </script>
</body>
</html>