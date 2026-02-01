<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $server_name = "localhost";
        $server_user_name = "root";
        $server_password = "";
        $db_name = "e_mobile_system";

        $conn = new mysqli($server_name, $server_user_name, $server_password, $db_name);

        if(!$conn){
            die("Database connection failed: " . mysqli_connect_error());
        }
    }
?>