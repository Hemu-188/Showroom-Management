
<html>
<head>
    <title>Admin Registration Form</title>
      <style>
        body{
 font-family: Arial, sans-serif;
 margin: 0;
 padding: 0;
 background-image: url('images/1.jpg');
 background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed; /* Keep the background image fixed */
            background-size: cover; /* Adjust background size */
            overflow: hidden; /* Hide overflow to prevent scrollbar */
        
      }.container {
  margin-top: 50px;
  max-width: 400px;
  margin-left: auto;
  margin-right: auto;
  padding: 20px;
  background-color: #f2f2f2;
  border-radius: 5px;
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
}


h2 {
  text-align: center;
  color: #333;
}

.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  margin-bottom: 5px;
  color: #666;
}

input[type="text"],
input[type="tel"],
input[type="password"],
select {
  width: 100%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
  background-color: #fff;
  color: #333;
  
}

button[type="submit"] {
  background-color: #4CAF50;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  width: 100%;
}

button[type="submit"]:hover {
  background-color: #45a049;
}

.error-message {
  color: red;
  font-size: 14px;
  margin-top: 5px;
}

.success-message {
  color: green;
  font-size: 14px;
  margin-top: 5px;
}

       
button[type="submit"] {
    background-color: #007bff;
    color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  width: 100%;
}

button[type="submit"]:hover {
  background-color: #007bff;
}

.error-message {
  color: red;
  font-size: 14px;
  margin-top: 5px;
}

.success-message {
    color: green;
    font-size: 14px;
    margin-top: 5px;
}
.hemant{
    margin-left: 5%;
    margin-right: 5%;
}
.btn{
    display: inline-block;
    margin-right: 100px;
}
.btn1{
    margin-right: 10px;
    float: right;
    display: inline-block;
    position: relative;
    margin-left: 30px;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    transition: all 0.3s ease;
}
.btn1 button:hover{
    background-color: #0056b3;
}

.btn1 button a {
    text-decoration: none;
    color: inherit;
}

.btn1 button a:hover {
    text-decoration: none;
    color: inherit;
}
.pray {
    display: inline-block;
    position: relative;
}

.pray button {
    margin-left: 30px;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.pray button:hover {
    background-color: #007bff;
}

.pray button a {
    text-decoration: none;
    color: inherit;
}

.pray button a:hover {
    text-decoration: none;
    color: inherit;
}
        </style>
        <script>
        
        function submitForm(event) {
            var form = document.getElementById('myForm');
            var firstname = form.elements['firstname'].value;
            var lastname = form.elements['lastname'].value;
            var mobilenum = form.elements['mobilenumber'].value;
            var email = form.elements['email'].value;
            var gender = form.elements['gender'].value;
            var pass = form.elements['password'].value;

            var isConfirmed = confirm('Admin Name: ' + firstname + ' ' + lastname +
                '\nMobile Number: ' + mobilenum + '\nEmail: ' + email +
                '\nGender: ' + gender + '\nPassword: ' + pass + '\n\nDo you want to submit the form?');

            if (!isConfirmed) {
                // Prevent the form from submitting if the user clicks "Cancel"
                event.preventDefault();
            }
        }
        
    
          </script>
</head>
<body style="font-family: 'Rubik Glitch Pop', system-ui;">
    <div class="container">
        <h2>Admin Registration</h2>
        <form id="myForm" method="post">
            <div class="form-group">
                <label for="firstname">First Name</label>
                <input type="text" id="first-name" name="firstname" required>
            </div>
            
            <div class="form-group">
                <label for="lastname">Last Name</label>
                <input type="text" id="last-name" name="lastname" required>
            </div>
            <div class="form-group">
                <label for="mobilenumber">Mobile Number</label>
                <input type="tel" id="mobilenumber" name="mobilenumber" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
           
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" name="submit"  onclick="submitForm(event)">Sign Up</button>
           
        </form>
    </div>
</body>
</html>
<?php

  include "config.php";
  if(isset($_POST['submit']))
  {
    extract($_POST);
       $add=mysqli_query($con ,"insert into admin(addfname,addlname,addmobile,addemail,addgender,addpass) values('$firstname','$lastname','$mobilenumber','$email','$gender','$password')")or die(mysqli_error($con));
	
	if ($add) {
		echo "<script>;";
		echo "window.alert('Data insert successfully....!');";
		echo 'window.location.href = "index.php";';
		echo "</script>";
	} else {
		echo "<script>;";
		echo "window.alert('Data error....!');";
		echo "</script>";
	}
  }
?>
