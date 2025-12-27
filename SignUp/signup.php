<?php
include 'connect.php';

if(isset($_POST['signupbtn']))
{
    $type = $_POST['txttype'];
    $username = $_POST['txtusername'];
    $password = $_POST['txtpass'];
    $confpass= $_POST['txtconfirmpass'];

    if($password==$confpass)
    {

        $sql="INSERT INTO login(LType,LUsername,LPassword) VALUES ('$type','$username','$password')";
        $result = mysqli_query($conn,$sql);
    
        if($result==true)
        {
            header("Location: Login.php");
            
        }
        else
        {
            header("Location: Signup.html");
    
        }

    }
   
}
else
{
    header("Location: Signup.html");

}
?>