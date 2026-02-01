<?php
    include('../db.php');
    if(isset($_POST['product-submit'])){

        function generateUniqueFilename($originalName) {
            $extension = pathinfo($originalName, PATHINFO_EXTENSION); 
            $uniqueName = time() . '_' . rand(1000, 9999) . '.' . $extension;
            return $uniqueName;
        }
    
        $photo = $_FILES['photo']['name'];
        $img1 = $_FILES['img1']['name'];
        $img2 = $_FILES['img2']['name'];
        $img3 = $_FILES['img3']['name'];
    
        $photo = generateUniqueFilename($photo);
        $img1 = generateUniqueFilename($img1);
        $img2 = generateUniqueFilename($img2);
        $img3 = generateUniqueFilename($img3);

        $product_type_value = $_POST['product-type-value'];
        $brand_name = $_POST['brand-name'];
        $product_name = $_POST['product-name'];
        $current_price = $_POST['current-price']; 
        $product_details = $_POST['product-details'];

        $target_dir = "../upload/";

        move_uploaded_file($_FILES['photo']['tmp_name'], $target_dir . $photo);
        move_uploaded_file($_FILES['img1']['tmp_name'], $target_dir . $img1);
        move_uploaded_file($_FILES['img2']['tmp_name'], $target_dir . $img2);
        move_uploaded_file($_FILES['img3']['tmp_name'], $target_dir . $img3);

        $sql = "INSERT INTO products_table (product_main_photo, additional_img1, additional_img2, additional_img3, product_type, brand, name, price, details) 
                VALUES ('$photo', '$img1', '$img2', '$img3', '$product_type_value', '$brand_name', '$product_name', '$current_price', '$product_details')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>alert('Earbuds Details Added'); window.location.href = '../admin.php';</script>";
        } else {
            echo "<script>alert('Error adding product details'); window.location.href = '../admin.php';</script>";
        }
    }

    if(isset($_POST['delete-btn'])){
        $product_id = $_POST['delete-id'];
        $sql_img = "SELECT p.product_main_photo, p.additional_img1, p.additional_img2, p.additional_img3 FROM products_table p 
                JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Earbuds' AND p.product_id = '$product_id'";
        $result_img = mysqli_query($conn, $sql_img);
        $row_img = mysqli_fetch_assoc($result_img);

        if($row_img){
            $product_main_photo = $row_img['product_main_photo'];
            $additional_img1 = $row_img['additional_img1'];
            $additional_img2 = $row_img['additional_img2'];
            $additional_img3 = $row_img['additional_img3'];

            $target_dir = "../upload/";

            if (file_exists($target_dir . $product_main_photo)) {
                unlink($target_dir . $product_main_photo);
            }
            if (file_exists($target_dir . $additional_img1)) {
                unlink($target_dir . $additional_img1);
            }
            if (file_exists($target_dir . $additional_img2)) {
                unlink($target_dir . $additional_img2);
            }
            if (file_exists($target_dir . $additional_img3)) {
                unlink($target_dir . $additional_img3);
            }

            $sql = "DELETE FROM products_table WHERE product_id = $product_id";
            $result = mysqli_query($conn, $sql);

            if($result){
                echo "<script>alert('Earbuds Details Deleted'); window.location.href = '../admin.php';</script>";
            }else{
                echo "<script>alert('Earbuds Details Not Deleted'); window.location.href = '../admin.php';</script>";
            }
        }else {
            echo "<script>alert('Product not found'); window.location.href = '../admin.php';</script>";
        }
    }

    if(isset($_POST['update-btn'])){
        $product_id = $_POST['update-id'];
        $sql = "SELECT * FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id WHERE c.type_name = 'Earbuds' AND p.product_id = '$product_id'";
        $result = mysqli_query($conn, $sql);
    
        if($result && mysqli_num_rows($result) > 0){
            $row_details = mysqli_fetch_assoc($result);
        }else{
            echo "<script>alert('Error Fetching Data!'); window.location.href = '../admin.php';</script>";
            exit();
        }
    }

    if(isset($_POST['product-update'])){
        $product_update_id = $_POST['product-update-id'];
        $brand_name = $_POST['brand-name'];
        $product_name = $_POST['product-name'];
        $current_price = $_POST['current-price']; 
        $product_details = $_POST['product-details'];

        $photo = $_FILES['photo']['name'];
        $img1 = $_FILES['img1']['name'];
        $img2 = $_FILES['img2']['name'];
        $img3 = $_FILES['img3']['name'];

        $target_dir = "../upload/";

        function generateUniqueFilename($originalName) {
            $extension = pathinfo($originalName, PATHINFO_EXTENSION); 
            $uniqueName = time() . '_' . rand(1000, 9999) . '.' . $extension;
            return $uniqueName;
        }

        $query = "SELECT p.product_main_photo, p.additional_img1, p.additional_img2, p.additional_img3 
                FROM products_table p JOIN type_categaries c ON p.product_type = c.type_id 
                WHERE c.type_name = 'Earbuds' AND p.product_id = '$product_update_id'";

        $result = mysqli_query($conn, $query);
        $row_details = mysqli_fetch_assoc($result);

        if ($photo) {
            if (!empty($row_details['product_main_photo']) && file_exists($target_dir . $row_details['product_main_photo'])) {
                unlink($target_dir . $row_details['product_main_photo']);
            }
            $photo = generateUniqueFilename($photo);
            move_uploaded_file($_FILES['photo']['tmp_name'], $target_dir . $photo);
        } else {
            $photo = $row_details['product_main_photo'];
        }

        if ($img1) {
            if (!empty($row_details['additional_img1']) && file_exists($target_dir . $row_details['additional_img1'])) {
                unlink($target_dir . $row_details['additional_img1']);
            }
            $img1 = generateUniqueFilename($img1);
            move_uploaded_file($_FILES['img1']['tmp_name'], $target_dir . $img1);
        } else {
            $img1 = $row_details['additional_img1'];
        }

        if ($img2) {
            if (!empty($row_details['additional_img2']) && file_exists($target_dir . $row_details['additional_img2'])) {
                unlink($target_dir . $row_details['additional_img2']);
            }
            $img2 = generateUniqueFilename($img2);
            move_uploaded_file($_FILES['img2']['tmp_name'], $target_dir . $img2);
        } else {
            $img2 = $row_details['additional_img2'];
        }

        if ($img3) {
            if (!empty($row_details['additional_img3']) && file_exists($target_dir . $row_details['additional_img3'])) {
                unlink($target_dir . $row_details['additional_img3']);
            }
            $img3 = generateUniqueFilename($img3);
            move_uploaded_file($_FILES['img3']['tmp_name'], $target_dir . $img3);
        } else {
            $img3 = $row_details['additional_img3'];
        }

        $sql = "UPDATE products_table 
                SET product_main_photo = '$photo', additional_img1 = '$img1', additional_img2 = '$img2', additional_img3 = '$img3', 
                    brand = '$brand_name', name = '$product_name', price = '$current_price', 
                    details = '$product_details' WHERE product_id = '$product_update_id'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>alert('Earbuds Details Updated'); window.location.href = '../admin.php';</script>";
        } else {
            echo "<script>alert('Earbuds Details Not Updated'); window.location.href = '../admin.php';</script>";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+SA:wght@100..400&display=swap" rel="stylesheet">
    <title>Document</title>
</head>
<body class="update-form-body">
    <div class="admin-login-photo">
        <img src="https://1.bp.blogspot.com/-PvbtFzgFD7I/XhN77DxQNnI/AAAAAAAAI7Y/XLb45t19OL4Oo8lqTqZrKMH3iZxWdUWlQCPcBGAYYCw/s400/E-Mobile-Logo.jpg"
            alt="">
    </div>
    <div class="product-update-form-div" style="position: relative;">
        <div class="offer-photo-form">
            <a href="../admin.php"><i class="fa-regular fa-rectangle-xmark close-icon-form"
                    style="color: #000000;"></i></a>
            <h1>Update Earbuds Details</h1>
            <?php if (!empty($row_details['product_main_photo'])): ?>
            <img src="../upload/<?php echo $row_details['product_main_photo']; ?>" alt="Current Product Photo"
                style="border: 2px black solid; margin: 10px 10px 0px; width: 100px;">
            <p style="color: green; margin-left:10px; ">Current Product Photo</p>
            <?php endif; ?>
            <form action="earBuds.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="product-update-id" value="<?php echo $row_details['product_id']; ?>">
                <label for="">Product Photo :-</label>
                <input type="file" name="photo" <?php echo empty($row_details['product_main_photo']) ? 'required' : '' ; ?>>
                <div class="additional-photos">
                    <p>Additional Photos <span>&#8595;</span></p>
                    <div class="photos-additional">
                        <label for="">Image 1</label>
                        <input type="file" name="img1" <?php echo empty($row_details['additional_img1']) ? 'required' : ''; ?>>
                        <label for="">Image 2</label>
                        <input type="file" name="img2" <?php echo empty($row_details['additional_img2']) ? 'required' : '' ; ?>>
                        <label for="">Image 3</label>
                        <input type="file" name="img3" <?php echo empty($row_details['additional_img3']) ? 'required' : '' ; ?>>
                    </div>
                </div>
                <label for="">Product Brand :-</label>
                <input type="text" name="brand-name" value="<?php echo $row_details['brand']; ?>" required>
                <label for="">Product Name :-</label>
                <input type="text" name="product-name" value="<?php echo $row_details['name']; ?>" required>
                <label for="">Product Offer Price :-</label>
                <input type="number" name="current-price" value="<?php echo $row_details['price']; ?>" required>
                <label for="">Product Details :-</label>
                <textarea name="product-details" id="" required><?php echo $row_details['details']; ?></textarea>
                <input type="submit" name="product-update" value="Update">
            </form>
        </div>
    </div>

    <div style="position: relative;"></div>

    <script src="../JS/script.js"></script>
    <script>
        additional_photos_form();
    </script>
</body>
</html>