<?php
    session_start();
    include('db.php');

    if(isset($_POST['feedback-submit'])){
        if (!isset($_SESSION['user_id'])){
            echo "<script>alert('Please log in to send feedback.'); window.location.href = 'login.php';</script>";
            exit;
        }

        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $feedback = $_POST['feedback'];

        $sql = "INSERT INTO feedback_table (name, email, number, feedback) VALUES ('$name', '$email', '$number', '$feedback')";
        $result = mysqli_query($conn, $sql);

        if($result){
            echo "<script>alert('Feedback send successfully'); window.location.href = 'index.php';</script>";
        }else{
            echo "<script>alert('Feedback send unsuccessfully'); window.location.href = 'index.php';</script>";
        }
    }

    if(isset($_POST['feedback-delete'])){
        $feedback_delete_id = $_POST['feedback-delete-id'];

        $sql = "DELETE FROM feedback_table WHERE feedback_id = $feedback_delete_id";

        $result = mysqli_query($conn, $sql);

        if($result){
            echo "<script>alert('Feedback Details Deleted Successfully'); window.location.href = 'admin.php';</script>";
        }else{
            echo "<script>alert('Feedback Details Deleted UnSuccessfully'); window.location.href = 'admin.php';</script>";
        }
    }

    if(isset($_POST['enquery-submit'])){
        if (!isset($_SESSION['user_id'])){
            echo "<script>alert('Please log in to send enquery or message or comment.'); window.location.href = 'login.php';</script>";
            exit;
        }
        $name = $_POST['name'];
        $email = $_POST['email'];
        $enquery = $_POST['comment'];

        $sql = "INSERT INTO enquery_table (name, email, enquery) VALUES ('$name', '$email', '$enquery')";
        $result = mysqli_query($conn, $sql);

        if($result){
            echo "<script>alert('Enquery send successfully'); window.location.href = 'index.php';</script>";
        }else{
            echo "<script>alert('Enquery send Unsuccessfully'); window.location.href = 'index.php';</script>";
        }
    }

    if(isset($_POST['message-delete'])){
        $message_delete_id = $_POST['message-delete-id'];
        $sql = "DELETE FROM enquery_table WHERE enquery_id = $message_delete_id";
        $result = mysqli_query($conn, $sql);

        if($result){
            echo "<script>alert('Enquery Details Deleted Successfully'); window.location.href = 'admin.php';</script>";
        }else{
            echo "<script>alert('Enquery Details Deleted UnSuccessfully'); window.location.href = 'admin.php';</script>";
        }
    }


?>