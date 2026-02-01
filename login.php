<?php
    session_start();
    include('db.php');

    if(isset($_POST['signup'])){
        $user_name = $_POST['user-name'];
        $email = $_POST['mail'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $sql_check = "SELECT * FROM sign_in_details WHERE user_name = '$user_name'";
        $result_checkup = mysqli_query($conn, $sql_check);

        if(mysqli_num_rows($result_checkup)){
            echo "<script>alert('Username already exists. So Think Correct User Name and Login Now.');</script>";
        }else{
            $sql = "INSERT INTO sign_in_details (user_name, email, password) VALUES ('$user_name', '$email', '$password')";
            $result = mysqli_query($conn, $sql);

            if($result){
                echo "<script>alert('SignIn Successfully Completed, Pls Login Now!'); window.location.href = 'login.php';</script>";
            }else{
                echo "<script>alert('Complete the Correct Details Again');</script>";
            }
        }
    }elseif(isset($_POST['login'])){
        $login_user_name = $_POST['user-name'];
        $login_password = $_POST['password'];

        $sql = "SELECT * FROM sign_in_details WHERE user_name='$login_user_name'";
        $result = mysqli_query($conn, $sql);

        if($row = mysqli_fetch_assoc($result)){
            if(password_verify($login_password, $row['password'])){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['user_name'];
                echo "<script>alert('Login Successfully Completed!'); window.location.href = 'index.php';</script>";
            }else{
                echo "<script>alert('Incorrect User name or Password!, Please try Again!');</script>";
            }
        }else{
            echo "<script>alert('Incorrect User name or Password!, Please try Again!');</script>";
        }
    }elseif(isset($_POST['reset'])){
        $forget_email = $_POST['mail'];
        $forget_password = $_POST['password'];
        $hashed_password_forget = password_hash($forget_password, PASSWORD_DEFAULT);

        $sql_checkmail = "SELECT * FROM sign_in_details WHERE email = '$forget_email'";
        $result_checkmail = mysqli_query($conn, $sql_checkmail);

        if(mysqli_num_rows($result_checkmail)){
            $sql_password_reset = "UPDATE sign_in_details SET password = '$hashed_password_forget' WHERE email = '$forget_email'";
            $result_password = mysqli_query($conn, $sql_password_reset);
            if($result_password){
                echo "<script>alert('Password Successfully Reset, Login Now!'); window.location.href = 'login.php';</script>";
            }else{
                echo "<script>alert('Email does not exist! Please enter the correct email.');</script>";
            }
        }else{
            echo "<script>alert('Email does not exist! Please enter the correct email.');</script>";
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
<body class="login-body">
    <div class="header">
        <div class="head-content">
            <div class="heading">
                <h1><a href="index.php">E-Mobile</a></h1>
                <a href="add-to-cart.php"><i class="fas fa-shopping-cart cart-icon"><div class="count-icon"><p><?php echo isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : '0'; ?></p></div></i></a>
                <a href="admin.php"><i class="fas fa-cogs"></i></a>
            </div>
        </div>
    </div>
    <div class="login">
        <div class="sign-in-login">
            <h1>Sign In</h1>
            <div class="sign-in-box">
                <div class="img-photo">
                    <img src="https://th.bing.com/th/id/OIP._EE3a9oOS3WcCRfmODMDOwHaE8?w=1785&h=1190&rs=1&pid=ImgDetMain" alt="">
                </div>
                <div class="sign-in-details" id="login-form-location">
                    <h2 class="rila">Log in Form</h2>
                    <form action="login.php" method="post">
                        <label for="">User Name</label>
                        <input type="text" placeholder="Enter User Name" name="user-name">
                        <label for="">Password</label>
                        <input type="text" placeholder="Enter Password" name="password">
                        <div class="forget">
                            <p><a href="logout.php">Logout?</a></p>
                            <a href="#" id="forget-link">Forget Password</a>
                        </div>
                        <input type="submit" name="login" value="Login">
                    </form>
                    <div class="account-link">
                        <a href="#" id="sign-in-link">Don't have an account ? Signin.</a>
                    </div>
                </div>
    
                <div class="sign-in-details sign-in-account-details" id="sign-in-details">
                    <h2>Sign In Form</h2>
                    <form action="login.php" method="post">
                        <label for="">User Name</label>
                        <input type="text" placeholder="Enter User Name" name="user-name" required>
                        <label for="">E-Mail</label>
                        <input type="email" placeholder="Enter Email" name="mail" required>
                        <label for="">Password</label>
                        <input type="text" placeholder="Enter Password" name="password" required>
                        <input type="submit"  name="signup" value="Sign In">
                    </form>
                    <div class="account-link">
                        <a href="#" id="login-link">Already have an account? Login.</a>
                    </div>
                </div>

                <div class="sign-in-details forget-password-form">
                    <h2>Reset Password Form</h2>
                    <form action="login.php" method="post">
                        <label for="">E-Mail</label>
                        <input type="email" placeholder="Enter Email" name="mail">
                        <label for="">New Password</label>
                        <input type="text" placeholder="Enter Password" name="password">
                        <input type="submit" name="reset" value="Sign In">
                    </form>
                    <div class="account-link">
                        <a href="#" id="login-link">Don't reset password. I know password.</a>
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

<script src="./JS/script.js"></script>
<script>
    login();
</script>
</body>
</html>