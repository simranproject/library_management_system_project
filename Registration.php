<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="CSS.css">
    <style>
        body {
            margin: 0;
            height: 100vh;
            background-image: url('https://substackcdn.com/image/fetch/f_auto,q_auto:good,fl_progressive:steep/https%3A%2F%2Fsubstack-post-media.s3.amazonaws.com%2Fpublic%2Fimages%2F66e2723b-ff28-4856-88e9-8c19c79f17d8_3864x2760.jpeg');
            background-size: cover;
            background-position: center;
            position: relative;
            font-family: Arial, sans-serif;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5); 
            z-index: -1; 
        }

       
        h1 {
            color: blue;
            text-align: center;
            padding-top: 20px;
            font-size: 2em; 
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); 
        }

        .box {
            width: 400px;
            padding: 20px;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.8); 
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .box input,
        .box button,
        .box select {
            width: 90%;
            padding: 12px;  
            margin: 10px 0;
            font-size: 14px; 
            border-radius: 5px;
        }

        .box input {
            border: 1px solid #ccc;
        }

        .box button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        .box button:hover {
            background-color: #0056b3;
        }

        .box a {
            color: rgb(72, 0, 255);
            font-size: 16px;  
            text-decoration: none;
        }

        .box a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px){
.box{
                width: 260px;
            }
        }
         @media (max-width: 360px){
            .box{
                width: 250px;
            }
            .box input,
        .box button,
        .box select {
            width: 90%}
         }
    </style>
    <script>
        function validateForm() {
            const name = document.getElementById("name").value;
            const email = document.getElementById("email").value;

            if (name === "" || email === "" || New === "" || password === "" || conformPassword === "") {
                alert("Please fill out all required fields.");
                return false;
            }

            // Validate email format
            const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            // Check if passwords match
            if (password !== conformPassword) {
                alert("Passwords do not match.");
                return false;
            }

            // Check password length
            if (password.length < 6) {
                alert("Password must be at least 6 characters long.");
                return false;
            }
            return true; // Allow form submission
        }
    </script>
</head>

<body>
    <div class="overlay"></div>

   
    <div class="box">
        <form align="center" action="code/actionregistrationform.php" method="post" style="font-size: 16px;">
            <h1><u> Registration Form</u></h1>
            Name: <input type="text" name="name" placeholder="Enter Your Name"><br><br><br>
            Email ID: <input type="email" name="email" placeholder="Enter Your Email ID"><br><br><br>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select><br><br>

            <label for="you_are">You are:</label>
            <select id="you_are" name="you_are" required>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select><br><br>

            New ID: <input type="text" name="id_user" placeholder="Make Your ID"><br><br><br>
            Password: <input type="password" name="password" placeholder="Make Your Password"><br><br><br>
            Confirm Password: <input type="password" name="conform_password" placeholder="Enter Confirm Password"><br><br><br>
   
            <button type="submit">Submit</button>

        </form>
    </div>

</body>

</html>

   