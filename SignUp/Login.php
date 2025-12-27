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


            if ($type === "Student") {
                header("Location:http://localhost/CW-01/CW/Student/home.html");
                exit(); 
               
            } elseif ($type === "Teacher") {
                header('Location: http://localhost/CW-01/CW/Teacher/home.html');
                exit();
                
            }
       
            
       
    } else {
        
       
    }
}
else
{
    
}


if (!empty($error)) {
    foreach ($error as $err) {
        echo '<script type="text/javascript">alert("' . $err . '");</script>';
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script defer src="validate.js"></script>
    <link rel="stylesheet" href="login.css">

        <style>
        @import url('https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap');
        </style>


<script type="text/javascript">
    
    document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('form');
    const email = document.getElementById('txtemail');
    const password = document.getElementById('txtpass');
    const type = document.getElementById('type');

    form.addEventListener('submit', (e) => {
        if (!validateInputs()) { 
            e.preventDefault(); // Prevent submission only if validation fails
        } 
    });

    const setError = (element, message) => {
        const inputControl = element.parentElement;
        let errorDisplay = inputControl.querySelector('.error');

        if (!errorDisplay) {
            errorDisplay = document.createElement("div");
            errorDisplay.className = "error";
            inputControl.appendChild(errorDisplay);
        }

        errorDisplay.innerText = message;
        errorDisplay.style.color = "red";
        element.classList.add('error-input');
        element.classList.remove('success');
    };

    const setSuccess = (element) => {
        const inputControl = element.parentElement;
        const errorDisplay = inputControl.querySelector('.error');

        if (errorDisplay) {
            errorDisplay.innerText = '';
        }
        element.classList.add('success');
        element.classList.remove('error-input');
    };

    const isValidEmail = (email) => {
        const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(String(email).toLowerCase());
    };

    const validateInputs = () => {
        let isValid = true;
        const emailValue = email.value.trim();
        const passwordValue = password.value.trim();
        const typeValue = type.value;

        if (typeValue === '') {
            setError(type, 'Please select a login type');
            isValid = false;
        } else {
            setSuccess(type);
        }

        if (emailValue === '') {
            setError(email, 'Email is required');
            isValid = false;
        } else if (!isValidEmail(emailValue)) {
            setError(email, 'Provide a valid email address');
            isValid = false;
        } else {
            setSuccess(email);
        }

        if (passwordValue === '') {
            setError(password, 'Password is required');
            isValid = false;
        } else {
            setSuccess(password);
        }

        return isValid;
    };
});


</script>


</head>
<body>


   <form  method="post" id="form">

    <div class="bg">

        <div class="flex-upper">

            <img src="01.png" alt="" class="logo">

            <nav>
                <ul>
                    <li><a href="../Home/home.html">Home</a></li>
                    <li><a href="../About Us/About Us.html">About Us</a></li>
                    <li><a href="../Contact Us/contact.html">Contact Us</a></li>
                    <li><a href="../Sports/sports.html">Sports</a></li>
                    <li><a href="../News/News.html">News & Events</a></li>
                </ul>
            </nav>

            <img src="batch-logo.png" alt="" class="batch-logo">

        </div>

        
        <div class="border">

            <div class="flex-down">
                
                <img src="login-img.png" alt="" class="login-img">
    
                <label for="" class="login">LOGIN</label>
                
                <select name="txttype" id="type" class="select">
                    <option value="">Login Type</option>
                    <option value="Student">Student</option>
                    <option value="Teacher">Teacher</option>
                </select>

                <div class="error"></div>
    
                <div class="input-control">
                    <input type="text" placeholder="Email" id="txtemail" name="txtusername">
                    <div class="error"></div>
                </div>
               
                <div class="input-control">
                    <input type="password" placeholder="Password" id="txtpass" name="txtpassword">
                    <div class="error"></div>
                </div>
                
              
               <input type="submit" name="loginbtn" id="loginbtn" value="Login">
        
                <div class="span">
    
                    <span class="signup-span">Don't have an account <a href="Signup.html">SignUp</a></span>
                    
                </div>
    
                <span class="follow-span">Follow us</span>
    
                <div class="social-media">
                    <a href="https://www.facebook.com/share/18Qs6s3yP9/?mibextid=wwXIfr"><img src="communication.png" alt="" class="fb"></a>
                    <a href="https://www.instagram.com/wcgs1927?igsh=d2toM3Qya2lvOWR6"><img src="instagram.png" alt="" class="insta"></a>
                    <a href="https://x.com/wcgssutton?s=21"><img src="twitter.png" alt="" class="x"></a>
                </div>
    
            </div>


        </div>
        
    </div>

   </form>

   
   
   















</body>
</html>