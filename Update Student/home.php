<?php
include 'connect.php';

$rows = null;
$dell =null;
$deleted=null;

if(isset($_POST['searchbtn']))
{
    $sid = $_POST["txtsid"];

    $sql="SELECT * FROM student WHERE sid='$sid'";
    $result = mysqli_query($conn, $sql);

     if(mysqli_num_rows($result)>0)
     {
        $rows=mysqli_fetch_assoc($result);
        $del=true;
     }
     else
     {
        $del=false;
     }

}
else
{
   
}

if(isset($_POST['updatebtn']))
{
    $id = mysqli_real_escape_string($conn, $_POST['txtsid']);
    $name = mysqli_real_escape_string($conn, $_POST['txtname']);
    $age = mysqli_real_escape_string($conn, $_POST['txtage']);
    $address = mysqli_real_escape_string($conn, $_POST['txtaddress']);
    $email = mysqli_real_escape_string($conn, $_POST['txtemail']);
    $mobile = mysqli_real_escape_string($conn, $_POST['txtmobile']);
    $gender = mysqli_real_escape_string($conn, $_POST['txtgender']);
    $birthdate = mysqli_real_escape_string($conn, $_POST['txtdate']);
    $FName = mysqli_real_escape_string($conn, $_POST['txtfname']);
    $FMobile = mysqli_real_escape_string($conn, $_POST['txtfmobile']);
    $MName = mysqli_real_escape_string($conn, $_POST['txtmname']);
    $MMobile = mysqli_real_escape_string($conn, $_POST['txtmmobile']);
    $EDate = mysqli_real_escape_string($conn, $_POST['txtedate']);


    

    // Corrected SQL query
    $sql1 = "UPDATE Student 
             SET SName='$name', SAge='$age', SAddress='$address', SEmail='$email', 
                 SMobile='$mobile', SGender='$gender', SBirthDate='$birthdate', 
                 SFatherName='$FName', SFatherMobile='$FMobile', 
                 SMotherName='$MName', SMotherMobile='$MMobile', 
                 SDate='$EDate' 
             WHERE sid='$id'";

    $result1 = mysqli_query($conn, $sql1);

    if($result1) {
        $deleted = true;  
        $rows = null;  
    } else {
        $deleted = false;  
    }

    mysqli_close($conn);
}


?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="home.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap');
        </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">  

 


    
</head>
<body class="body">

   <form method="post">

    <div class="top">

        <img src="logo.jpg" alt="" class="img">
        <nav>
            <ul>
                <li><a href="../Home/home.html">Home</a></li>
                <li><a href="../About Us/About Us.html">About Us</a></li>
                <li><a href="../Contact Us/contact.html">Contact Us</a></li>
                <li><a href="../Sports/sports.html">Sports</a></li>
                <li><a href="../News/News.html">News & Events</a></li>
            </ul>
        </nav>
    
        <a class="btn" href="../Teacher/home.html">Back</a>

    </div>

    <div class="batch">
        <img src="batch-logo.png" alt="" class="batch-logo">
    </div>

    <h1>UPDATE STUDENT DETAILS OF <br>WALLINGTON COUNTRY GRAMMAR SCHOOL</h1>

        <div class="search">
         
            
        <input type="text" name="txtsid" placeholder="Search" class="srch" value="<?php echo isset($_POST['txtsid']) ? htmlspecialchars($_POST['txtsid']) : ''; ?>">
        <button class="srchbtn"  name="searchbtn"><img src="search.png" alt="" class="srchimg"></button>
             
        </div>
            
   
    <div class="form-cont">

        <div class="left">


            <label for="" >Name</label>
            <input type="text" placeholder="Name" name="txtname" value="<?php echo ($rows) ? htmlspecialchars($rows['SName']) : ''; ?>"  >
            

            <label for="">Age</label>
            <input type="number" placeholder="Age" name="txtage" value="<?php echo ($rows) ? htmlspecialchars($rows['SAge']) : ''; ?>"  >

            <label for="">Address</label>
            <input type="text" placeholder="Address" name="txtaddress" value="<?php echo ($rows) ? htmlspecialchars($rows['SAddress']) : ''; ?>" >

            <label for="">Email</label>
            <input type="email" placeholder="example@gmail.com" name="txtemail" value="<?php echo ($rows) ? htmlspecialchars($rows['SEmail']) : ''; ?>">
            
            <label for="">Mobile</label>
            <input type="tel" placeholder="(000)-000-0000" name="txtmobile" value="<?php echo ($rows) ? htmlspecialchars($rows['SMobile']) : ''; ?>">

            <label for="">Gender</label>
            <select name="txtgender" id="">
                <option value="Male" <?php echo ($rows && $rows['SGender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo ($rows && $rows['SGender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo ($rows && $rows['SGender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>

        </div>

        <div class="right">

            <label for="">Birth Date</label>
            <input type="date" name="txtdate" value="<?php echo ($rows) ? htmlspecialchars($rows['SBirthDate']) : ''; ?>">

            <label for="">Father Name</label>
            <input type="text" placeholder="Father Name" name="txtfname" value="<?php echo ($rows) ? htmlspecialchars($rows['SFatherName']) : ''; ?>" >

            <label for="">Father Mobile</label>
            <input type="tel" placeholder="(000)-000-0000" name="txtfmobile" value="<?php echo ($rows) ? htmlspecialchars($rows['SFatherMobile']) : ''; ?>" >

            <label for="">Mother Name</label>
            <input type="text" placeholder="Mother Name" name="txtmname"  value="<?php echo ($rows) ? htmlspecialchars($rows['SMotherName']) : ''; ?>" >

            <label for="">Mother Mobile</label>
            <input type="tel" placeholder="(000)-000-0000" name="txtmmobile" value="<?php echo ($rows) ? htmlspecialchars($rows['SMotherMobile']) : ''; ?>" >

            <label for="">Enrollment Date</label>
            <input type="date" placeholder="YYYY/MM/DD" name="txtedate"  value="<?php echo ($rows) ? htmlspecialchars($rows['SDate']) : ''; ?>" >

        </div>

    </div>

  
    <div style="text-align: center; padding-bottom : 40px;">
            <?php 

              if (isset($deleted) && $deleted) {
                     echo '<div style="color: green; font-weight: bold;">Record Updated Successfully</div>';
              } elseif (isset($deleted) && !$deleted) {
                     echo '<div style="color: red; font-weight: bold;">Error: Record is not updated</div>';
             }

             if (isset($del)) {  
                if ($del === true) {
                    echo "<p style='color: green; text-align: center; font-weight: bold;'>Record Found</p>";
                } elseif ($del === false) {
                    echo "<p style='color: red; text-align: center; font-weight: bold;'>No Record Found</p>";
                }
            }

             ?>
    </div>
  

    <div class="add-up-btn">
        <input type="submit" class="add" name="updatebtn" value="UPDATE">
        
    </div>

   </form>

    <div class="footer">

        <footer class="h3"> Copyright © 2025 Wallington County Grammar School </footer> <br>
        <footer class="h4">Wallington County Grammar School is part of the Greenshaw Learning Trust, a charitable company limited by guarantee registered in England & Wales, company number 7633694.
            Registered at Greenshaw Learning Trust, ORU Sutton, Throwley Way, Sutton, SM1 4AF, Tel: 0203 988 0218.</footer>

    </div>   
    
</body>
</html>
