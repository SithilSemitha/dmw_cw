<?php
include 'connect.php';

$rows = null;
$dell =null;
$deleted=null;

if(isset($_POST['searchbtn']))
{
    $stid = $_POST["txtsid"];

    $sql="SELECT SName,SEmail FROM student WHERE sid='$stid'";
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

    if(isset($_POST['savebtn']))
    {
        $id = $_POST['txtsid'];
        $name = $_POST['txtname'];
        $email = $_POST['txtemail'];
        $date = $_POST['txtdate'];
        $fees = $_POST['txtfees'];

        $sql1 ="INSERT INTO payment(studentid,StudentName,StudentEmail,PDate,Fees) VALUES ('$id','$name','$email','$date','$fees')";
        $result1 = mysqli_query($conn,$sql1);

        if($result1)
         {
            $deleted = true;  
            $rows = null;  
        } else {
            $deleted = false;  
        }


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
    
        <h1>STUDENT PAYMENTS OF<br>WALLINGTON COUNTRY GRAMMAR SCHOOL</h1>
    
            <div class="search">
                <input type="text" class="srch" placeholder="Enter Student ID?s" name="txtsid" value="<?php echo isset($_POST['txtsid']) ? htmlspecialchars($_POST['txtsid']) : ''; ?>">
                <button class="srchbtn" name="searchbtn" ><img src="search.png" alt="" class="srchimg"></button>
                
            </div>
                
       
        <div class="form-cont">
    
            <div class="left">
    
    
                <label for="">Name</label>
                <input type="text" placeholder="" name="txtname" value="<?php echo ($rows) ? htmlspecialchars($rows['SName']) : ''; ?>" >
    
                <label for="">Date</label>
                <input type="date" name="txtdate">
    
               
            </div>
    
            <div class="right">
    
                <label for="">Email</label>
                <input type="email" name="txtemail" value="<?php echo ($rows) ? htmlspecialchars($rows['SEmail']) : ''; ?>">
    
                <label for="">Term Fees</label>
                <input type="text" name="txtfees">
    
                
    
            </div>
    
        </div>

        <div style="text-align: center; padding-bottom : 60px;">
            <?php 
              if (isset($deleted) && $deleted) {
                     echo '<div style="color: green; font-weight: bold;">Record Inserted Successfully</div>';
              } elseif (isset($deleted) && !$deleted) {
                     echo '<div style="color: red; font-weight: bold;">Error: Student Not Found or Insertion Failed</div>';
             }
             ?>
        </div>

        <div style="text-align: center; padding-bottom : 60px;">
        <?php 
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
            <button class="add" type="submit" name="savebtn">SAVE</button>
            
        </div>
    


    </form>

    <div class="footer">

        <footer class="h3"> Copyright © 2025 Wallington County Grammar School </footer> <br>
        <footer class="h4">Wallington County Grammar School is part of the Greenshaw Learning Trust, a charitable company limited by guarantee registered in England & Wales, company number 7633694.
            Registered at Greenshaw Learning Trust, ORU Sutton, Throwley Way, Sutton, SM1 4AF, Tel: 0203 988 0218.</footer>

    </div>   
    
</body>
</html>
