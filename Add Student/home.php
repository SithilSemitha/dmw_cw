<?php

include'connect.php';
$deleted=null;
$result1="";


if(isset($_POST['addbtn']))
{
    $name=$_POST['txtname'];
    $age = $_POST['txtage'];
    $address = $_POST['txtaddress'];
    $email = $_POST['txtemail'];
    $mobile = $_POST['txtmobile'];
    $gender = $_POST['txtgender'];
    $birthdate = $_POST['txtdate'];
    $FName = $_POST['txtfname'];
    $FMobile = $_POST['txtfmobile'];
    $MName = $_POST['txtmname'];
    $MMobile = $_POST['txtmmobile'];
    $EDate = $_POST['txtedate'];
    $loginId=$_POST['loginid'];


    $sql="INSERT INTO Student(SName,SAge,SAddress,SEmail,SMobile,SGender,SBirthDate,SFatherName,SFatherMobile,SMotherName,SMotherMobile,SDate,login_id) VALUES ('$name','$age','$address','$email','$mobile','$gender','$birthdate','$FName','$FMobile','$MName','$MMobile','$EDate',' $loginId')";
    $result1 = mysqli_query($conn,$sql);

    if($result1) {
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

    <script>

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("form");
    const name = document.getElementById("nametxt");
    const age = document.getElementById("agetxt");
    const address = document.getElementById("addresstxt");
    const email = document.getElementById("emailtxt");
    const mobile = document.getElementById("mobiletxt");
    const gender = document.getElementById("gendertxt");
    const birthdate = document.getElementById("datetxt");
    const fathername = document.getElementById("fnametxt");
    const fathermobile = document.getElementById("fmobiletxt");
    const mothername = document.getElementById("mnametxt");
    const mothermobile = document.getElementById("mmobiletxt");
    const enrolldate = document.getElementById("enrolldatetxt");

    form.addEventListener("submit", function (e) {
        let isValid = validateInputs();

        if (!isValid) {
            e.preventDefault(); // Prevent submission only if validation fails
        }
    });

    function setError(element, message) {
        const inputControl = element.parentElement;
        const errorDisplay = inputControl.querySelector(".error");
        errorDisplay.innerText = message;
        inputControl.classList.add("error");
        inputControl.classList.remove("success");
    }

    function setSuccess(element) {
        const inputControl = element.parentElement;
        const errorDisplay = inputControl.querySelector(".error");
        errorDisplay.innerText = "";
        inputControl.classList.add("success");
        inputControl.classList.remove("error");
    }

    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(String(email).toLowerCase());
    }

    function validateInputs() {
        let isValid = true; // Track overall form validation

        if (name.value.trim() === "") {
            setError(name, "Name is required");
            isValid = false;
        } else {
            setSuccess(name);
        }

        if (age.value.trim() === "") {
            setError(age, "Age is required");
            isValid = false;
        } else {
            setSuccess(age);
        }

        if (address.value.trim() === "") {
            setError(address, "Address is required");
            isValid = false;
        } else {
            setSuccess(address);
        }

        if (email.value.trim() === "") {
            setError(email, "Email is required");
            isValid = false;
        } else if (!isValidEmail(email.value.trim())) {
            setError(email, "Provide a valid email address");
            isValid = false;
        } else {
            setSuccess(email);
        }

        if (mobile.value.trim() === "") {
            setError(mobile, "Mobile is required");
            isValid = false;
        } else {
            setSuccess(mobile);
        }

        if (gender.value.trim() === "Select Gender") {
            setError(gender, "Gender is required");
            isValid = false;
        } else {
            setSuccess(gender);
        }

        if (birthdate.value.trim() === "") {
            setError(birthdate, "Birthdate is required");
            isValid = false;
        } else {
            setSuccess(birthdate);
        }

        if (fathername.value.trim() === "") {
            setError(fathername, "Father Name is required");
            isValid = false;
        } else {
            setSuccess(fathername);
        }

        if (fathermobile.value.trim() === "") {
            setError(fathermobile, "Father mobile is required");
            isValid = false;
        } else {
            setSuccess(fathermobile);
        }

        if (mothername.value.trim() === "") {
            setError(mothername, "Mother name is required");
            isValid = false;
        } else {
            setSuccess(mothername);
        }

        if (mothermobile.value.trim() === "") {
            setError(mothermobile, "Mother mobile is required");
            isValid = false;
        } else {
            setSuccess(mothermobile);
        }

        if (enrolldate.value.trim() === "") {
            setError(enrolldate, "Enrollment date is required");
            isValid = false;
        } else {
            setSuccess(enrolldate);
        }

        return isValid;
    }
});


    </script>



   

</head>
<body class="body">

   <form  method="post" id="form">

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

    <h1>STUDENT REGISTRATION OF <br>WALLINGTON COUNTRY GRAMMAR SCHOOL</h1>
   
    <div class="form-cont">

        <div class="left">

            <div class="logid">
                <label for="">LoginID</label>
                <input type="text" name="loginid" id="loginid">
            </div>
          

            <div class="input-control">
                <label for="">Name</label>
                <input type="text" placeholder="Name" name="txtname" id="nametxt">
                <div class="error"></div>
            </div>
          
            <div class="input-control">
                <label for="">Age</label>
                <input type="number" placeholder="Age" name="txtage" id="agetxt">
                <div class="error"></div>
            </div>
           
            <div class="input-control">
                <label for="">Address</label>
                <input type="text" placeholder="Address" name="txtaddress" id="addresstxt">
                <div class="error"></div>
            </div>
            
            <div class="input-control">
                <label for="">Email</label>
                <input type="text" placeholder="example@gmail.com" name="txtemail" id="emailtxt">
                <div class="error"></div>
            </div>
            
            <div class="input-control">
                <label for="">Mobile</label>
                <input type="tel" placeholder="(000)-000-0000" name="txtmobile" id="mobiletxt">
                <div class="error"></div>
            </div>
            
            <div class="input-control">
                <label for="">Gender</label>
                <select name="txtgender" id="gendertxt">
                <option value="Select Gender">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            <div class="error"></div>
            </div>
            

        </div>

        <div class="right">

            <div class="input-control">
                <label for="">Birth Date</label>
                <input type="date" name="txtdate" id="datetxt">
                <div class="error"></div>
            </div>
            
            <div class="input-control">
                <label for="">Father Name</label>
                <input type="text" placeholder="Father Name" name="txtfname" id="fnametxt">
                <div class="error"></div>
            </div>
            
            <div class="input-control">
                <label for="">Father Mobile</label>
                <input type="tel" placeholder="(000)-000-0000" name="txtfmobile" id="fmobiletxt">
                <div class="error"></div>
            </div>
            
            <div class="input-control">
                <label for="">Mother Name</label>
                <input type="text" placeholder="Mother Name" name="txtmname" id="mnametxt">
                <div class="error"></div>
            </div>
           
            <div class="input-control">
                <label for="">Mother Mobile</label>
                <input type="tel" placeholder="(000)-000-0000" name="txtmmobile" id="mmobiletxt">
                <div class="error"></div>
            </div>
           
            <div class="input-control">
                <label for="">Enrollment Date</label>
                <input type="date" placeholder="YYYY/MM/DD" name="txtedate" id="enrolldatetxt">
                <div class="error"></div>
            </div>
           

        </div>

    </div>

    <div class="add-up-btn">
        <input type="submit" class="addbtn" name="addbtn">
     <input type="reset" name="" class="update">
    </div>

    <div style="text-align: center; ">
            <?php 
              if (isset($deleted) && $deleted) {
                     echo '<div style="color: green; font-weight: bold;">Record Added Successfully</div>';
              } elseif (isset($deleted) && !$deleted) {
                     echo '<div style="color: red; font-weight: bold;">Record is not updated</div>';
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