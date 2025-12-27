
<?php
include 'connect.php';

$rows = null;
$dell =null;


if(isset($_POST['searchbtn']))
{
    $lid = $_POST["txtlid"];

    $sql="SELECT * FROM student WHERE login_id='$lid'";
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
    
        <a class="btn" href="../Student/home.html">Back</a>

    </div>

    <div class="batch">
        <img src="batch-logo.png" alt="" class="batch-logo">
    </div>

    <h1>STUDENT DETAILS OF <br>WALLINGTON COUNTRY GRAMMAR SCHOOL</h1>


      <div class="search">
         
            
        <input type="text" name="txtlid" placeholder="Enter login ID" class="srch" value="<?php echo isset($_POST['txtlid']) ? htmlspecialchars($_POST['txtlid']) : ''; ?>">
        <button class="srchbtn"  name="searchbtn"><img src="search.png" alt="" class="srchimg"></button>
             
        </div>

      
   
    <div class="form-cont">

        <div class="left">


            <label for="" >Name</label>
            <input type="text" placeholder="Name" value="<?php echo ($rows) ? htmlspecialchars($rows['SName']) : ''; ?>" readonly>
            

            <label for="">Age</label>
            <input type="number" placeholder="Age" value="<?php echo ($rows) ? htmlspecialchars($rows['SAge']) : ''; ?>" readonly   >

            <label for="">Address</label>
            <input type="text" placeholder="Address" value="<?php echo ($rows) ? htmlspecialchars($rows['SAddress']) : ''; ?>" readonly>

            <label for="">Email</label>
            <input type="email" placeholder="example@gmail.com" value="<?php echo ($rows) ? htmlspecialchars($rows['SEmail']) : ''; ?>" readonly>
            
            <label for="">Mobile</label>
            <input type="tel" placeholder="(000)-000-0000" value="<?php echo ($rows) ? htmlspecialchars($rows['SMobile']) : ''; ?>" readonly>

            <label for="">Gender</label>
            <select name="" id="">
                <option value="Male" <?php echo ($rows && $rows['SGender'] == 'Male') ? 'selected' : ''; ?> readonly>Male</option>
                <option value="Female" <?php echo ($rows && $rows['SGender'] == 'Female') ? 'selected' : ''; ?> readonly>Female</option>
                <option value="Other" <?php echo ($rows && $rows['SGender'] == 'Other') ? 'selected' : ''; ?> readonly>Other</option>
            </select>

        </div>

        <div class="right">

            <label for="">Birth Date</label>
            <input type="date" value="<?php echo ($rows) ? htmlspecialchars($rows['SBirthDate']) : ''; ?>" readonly>

            <label for="">Father Name</label>
            <input type="text" placeholder="Father Name" value="<?php echo ($rows) ? htmlspecialchars($rows['SFatherName']) : ''; ?>" readonly>

            <label for="">Father Mobile</label>
            <input type="tel" placeholder="(000)-000-0000" value="<?php echo ($rows) ? htmlspecialchars($rows['SFatherMobile']) : ''; ?>" readonly>

            <label for="">Mother Name</label>
            <input type="text" placeholder="Mother Name" value="<?php echo ($rows) ? htmlspecialchars($rows['SMotherName']) : ''; ?>" readonly>

            <label for="">Mother Mobile</label>
            <input type="tel" placeholder="(000)-000-0000" value="<?php echo ($rows) ? htmlspecialchars($rows['SMotherMobile']) : ''; ?>" readonly>

            <label for="">Enrollment Date</label>
            <input type="date" placeholder="YYYY/MM/DD"  value="<?php echo ($rows) ? htmlspecialchars($rows['SDate']) : ''; ?>" readonly>

        </div>

    </div>

    <div style="text-align: center; padding-bottom : 30px; ">
            <?php 
             if ($del === true) {
                echo "<p style='color: green; text-align: center; font-weight: bold;'>Record Found</p>";
            } 
            else if ($del === false)
            {
                echo "<p style='color: red; text-align: center; font-weight: bold;'>No Record Found</p>";
            }

             ?>
        </div>

   </form>

    <div class="footer">

        <footer class="h3"> Copyright © 2025 Wallington County Grammar School </footer> <br>
        <footer class="h4">Wallington County Grammar School is part of the Greenshaw Learning Trust, a charitable company limited by guarantee registered in England & Wales, company number 7633694.
            Registered at Greenshaw Learning Trust, ORU Sutton, Throwley Way, Sutton, SM1 4AF, Tel: 0203 988 0218.</footer>

    </div>   
    
</body>
</html>
