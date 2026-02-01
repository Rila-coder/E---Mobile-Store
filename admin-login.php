<?php
    include('db.php');
    session_start();
    if(isset($_POST['admin-login-submit'])){
        $login_admin_name = $_POST['admin-name'];
        $login_admin_password = $_POST['admin-password'];

        $sql = "SELECT * FROM admin_login_table WHERE admin_name = '$login_admin_name'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if(mysqli_num_rows($result)){
            if($login_admin_password == $row['admin_password']){
                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['admin_name'] = $row['admin_name'];
                echo "<script>alert('Login Successfully Completed!'); window.location.href = 'admin.php';</script>";
            }else{
                echo "<script>alert('Incorrect User name or Password!, Please try Again!');</script>";
            }
            }else{
                echo "<script>alert('Incorrect User name or Password!, Please try Again!');</script>";
            }
        }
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
                <a href="admin.php"><i class="fas fa-cogs"></i></a>
            </div>
        </div>
    </div>

    <div class="admin-login-heading">
        <h1>Admin Login Page</h1>
    </div>

    <div class="admin-login-page-design">
        <div class="admin-login-columns">
            <div class="admin-login-photo">
                <img src="https://tse2.mm.bing.net/th?id=OIP.WOQ25_3cn6Vm_CLd2_3YUQHaHa&rs=1&pid=ImgDetMain" alt="">
            </div>
            <div class="admin-login-form">
                <div class="form">
                    <h2>Login Form Only Admin</h2>
                    <form action="admin-login.php" method="post">
                        <label for="">Admin Name :-</label>
                        <input type="text" name="admin-name" required>
                        <label for="">Password</label>
                        <input type="text" name="admin-password" required>
                        <input type="submit" name="admin-login-submit" value="Login">
                    </form>
                    <div class="admin-logout">
                        <p><a href="admin-logout.php" style="text-decoration: none;">Logout?</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer" style="position: relative;">
        <div class="footer-details">
            <div class="company-name">
                <span>&copy; E-Mobile.... All rights reserved.</span>
            </div>
        </div>
    </div>
    <script src=""></script>
</body>
</html>