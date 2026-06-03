<?php
	session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            overflow: hidden;
            
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('images/1.jpg');
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed; /* Keep the background image fixed */
            background-size: cover; /* Adjust background size */
            overflow: hidden; /* Hide overflow to prevent scrollbar */
        }
         

        

        .login-form {
            background-color: #f2f2f2;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .login-form h2 {
            color: #2c3e50;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: flex;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            
            
        }
        .form-group input:hover {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            background-color: rgb(231, 231, 231);
            
        }


        #login{
            background-color: #3498db;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            
        }
        #login:hover{
            background-color: #2c3e50;
        }
        #sign:hover{
            background-color: #c6ddf5;
            border-radius: 2px;
        }
        .error {
        color: red;
    }
    </style>
</head>
<body style="font-family: 'Rubik Glitch Pop', system-ui;">
    <div class="login-form">
        <h2> Admin Login</h2>
        <form id="loginForm" method="POST">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="log_email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="log_password" required>
            </div>
           
            <script>
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const submitBtn = document.getElementById('submitBtn');

    submitBtn.addEventListener('click', function() {
        let valid = true;

        // Email validation
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!emailPattern.test(emailInput.value)) {
            emailError.textContent = 'Please enter a valid email address.';
            valid = false;
        } else {
            emailError.textContent = '';
        }

        // Password validation
        if (passwordInput.value.length < 4 || passwordInput.value.length > 6) {
            passwordError.textContent = 'Password must be between 4 and 6 characters.';
            valid = false;
        } else {
            passwordError.textContent = '';
        }

        // If all validations pass, submit the form
        if (valid) {
            // Here you can submit the form or perform any other action
            console.log('Form submitted successfully.');
        }
    });
</script>
            <div class="form-group"><br>
                <input type="submit" value="Login" id="login" name="login">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <br>
              
            </div>
        </form>
        <p class="mt-5 login-form__footer">Dont have account? <a href="register.php" class="text-primary">Sign Up</a> now</p>
                          
    </div>

    <script>
        function submitForm() {
            // You can add logic here to handle form submission
            // For simplicity, this example only shows an alert
            alert('Form submitted!');
        }
    </script>
</body>

</html>
<?php
	include "config.php";
	if(isset($_POST['login']))
	{
		extract($_POST);

		$email=mysqli_real_escape_string($con,$_POST['log_email']);
		$password=mysqli_real_escape_string($con,$_POST['log_password']);
		$log=mysqli_query($con,"select * from admin where addemail='$email' and addpass='$password'") or die(mysqli_error($con));
		if(mysqli_num_rows($log)>0){
			
			$fetch=mysqli_fetch_array($log);
			$_SESSION['id']=$fetch['Id'];
			$_SESSION['email']=$fetch['email'];

			echo "<script>";
			echo "alert('Login Successful.');";
            echo "window.location.href = 'adminHome.php';";
			echo "</script>";
			
		}
		else{
			echo "<script>";
			echo "alert('Login Failed.');";
            echo "window.location.href = 'index.php';";
			echo "</script>";
			
		}
	}

?>
