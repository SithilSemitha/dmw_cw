<?php
session_start();
include 'connect.php';

$error = array();

if (isset($_POST['loginbtn'])) {
    $type = $_POST['txttype'];
    $username = $_POST['txtusername'];
    $password = $_POST['txtpassword'];

    // Prepare SQL query to check for the user
    $sql = "SELECT * FROM login WHERE LType='$type' AND LUsername='$username' AND LPassword='$password'";
    $result = mysqli_query($conn,$sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

            $_SESSION['LType'] = $type;
            $_SESSION['LUsername'] = $username;
            $_SESSION['LPassword'] = $password;

            // Redirect based on user type
            if ($type === "Student") {
                header("Location: http://localhost/CW/Student/home.html");
                exit(); // Exit to prevent further code execution after redirect
            } elseif ($type === "Teacher") {
                header('Location: http://localhost/CW/Teacher/home.html');
                exit(); // Exit to prevent further code execution after redirect
            }
       
    } else {
        
        $error[] = "Invalid Username or Password";
    }
}
else
{
    echo "sssss";
}


if (!empty($error)) {
    foreach ($error as $err) {
        echo '<script type="text/javascript">alert("' . $err . '");</script>';
    }
}
?>
