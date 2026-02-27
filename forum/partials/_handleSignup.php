<?php
$showError = "false";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    include "_dbconnect.php";
    $user_email = $_POST['signupEmail'];
    $user_password = $_POST['signupPassword'];
    $user_cpassword = $_POST['signupCpassword'];

    // Check whether email exists 
    $existSql = "SELECT * FROM `users` WHERE user_email = '$user_email'";
    $result = mysqli_query($conn,$existSql);
    $num_rows = mysqli_num_rows($result);
    if($num_rows>0){
        $showErr = "Email already in use";
    }
    else{
        if($user_password == $user_cpassword){
            $hash = password_hash($user_password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO `users` (`user_email`, `user_password`, `created_at`) VALUES ('$user_email', '$hash', CURRENT_TIMESTAMP())";
            $result = mysqli_query($conn,$sql);
            // echo $result;
            if($result){
                $showResult = true;
                header("Location: /forum/index.php?signupsuccess=true");
                exit();
            }
        }
        else{
            $showErr = "Passwords do not match";
        }
    }
    header("Location: /forum/index.php?signupsuccess=false&error=$showError");
}

?>