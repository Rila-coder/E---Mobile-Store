<?php
    include('../db.php');
    if(isset($_POST['offer-main-photo-submit'])){
        $img1 = $_FILES['front-file-1']['name'];
        $img2 = $_FILES['front-file-2']['name'];
        $img3 = $_FILES['front-file-3']['name'];

        $target_dir = "../upload/";

        function generateUniqueFilename($originalName) {
            $extension = pathinfo($originalName, PATHINFO_EXTENSION); 
            $uniqueName = time() . '_' . rand(1000, 9999) . '.' . $extension;
            return $uniqueName;
        }

        $sql = "SELECT * FROM offer_photo_table";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if ($img1) {
            if (!empty($row['img1']) && file_exists($target_dir . $row['img1'])) {
                unlink($target_dir . $row['img1']);
            }
            $img1 = generateUniqueFilename($img1);
            move_uploaded_file($_FILES['front-file-1']['tmp_name'], $target_dir . $img1);
        } else {
            $img1 = $row['img1'];
        }

        if ($img2) {
            if (!empty($row['img2']) && file_exists($target_dir . $row['img2'])) {
                unlink($target_dir . $row['img2']);
            }
            $img2 = generateUniqueFilename($img2);
            move_uploaded_file($_FILES['front-file-2']['tmp_name'], $target_dir . $img2);
        } else {
            $img2 = $row['img2'];
        }

        if ($img3) {
            if (!empty($row['img3']) && file_exists($target_dir . $row['img3'])) {
                unlink($target_dir . $row['img3']);
            }
            $img3 = generateUniqueFilename($img3);
            move_uploaded_file($_FILES['front-file-3']['tmp_name'], $target_dir . $img3);
        } else {
            $img3 = $row['img3'];
        }

        $sql_update = "UPDATE offer_photo_table SET img1 = '$img1', img2 = '$img2', img3 = '$img3'";
        $result_update = mysqli_query($conn, $sql_update);

        if($result_update){
            echo "<script>alert('Offer Front Photo Update'); window.location.href = '../admin.php';</script>";
        }else{
            echo "<script>alert('Offer Front Photo Not Update'); window.location.href = '../admin.php';</script>";
        }

    }
?>