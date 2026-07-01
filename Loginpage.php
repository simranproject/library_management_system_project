<!DOCTYPE html> 
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            background-image: url('https://substackcdn.com/image/fetch/f_auto,q_auto:good,fl_progressive:steep/https%3A%2F%2Fsubstack-post-media.s3.amazonaws.com%2Fpublic%2Fimages%2F66e2723b-ff28-4856-88e9-8c19c79f17d8_3864x2760.jpeg');
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
        }

       
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5); 
            z-index: 0; 
        }

      
        h1 {
            color: white;
            text-align: center;
            padding-top: 20px;
            font-size: 3em; 
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); 
            z-index: 1;
            position: relative;
        }

        .box {
            width: 300px;
            padding: 20px;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            text-align: center;
            z-index: 1; 
            position: relative;
        }

        .box input,
        .box button {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            font-size: 16px;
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
            font-size: 18px;
            text-decoration: none;
        }

        .box a:hover {
            text-decoration: underline;
        }
         @media (max-width: 768px){
                .box input,
        .box button {
            width: 90%;
        }
         }
         @media (max-width: 480px){
            .box{
                width: 240px;
            }
            .box input,
        .box button {
            width: 90%;
        }
         }
    </style>
</head>

<body>

    <div class="overlay"></div>

    <h1>Login</h1>

    <div class="box">
        <form action="code/actionlogin.php" method="post" onsubmit="return validateForm()">
            Your Email: <input type="email" id="email" name="email" placeholder="Enter Your Email">
            Password: <input type="password" id="Password" name="Password" placeholder="Enter Your Password">
            Confirm Password: <input type="password" id="Conform_password" name="Conform_password" placeholder="Enter Confirm Password">
            

            <a href="Registration.php" style="color: rgb(72, 0, 255); font-size: 15px;">Create Your New ID</a><br><br><br>
             <a href="admin/adminlogin.php" style="color: rgb(72, 0, 255); font-size: 15px;">Admin Login</a>
            <button type="submit">Submit</button>
        </form>
    </div>

    <script>
        function validateForm() {
    const email = document.getElementById("email").value;
    const password = document.getElementById("Password").value;
    const confirmPassword = document.getElementById("Conform_password").value;

    if (email === "" || password === "" || confirmPassword === "") {
        alert("Please fill out all required fields.");
        return false;
    }
    if (password !== confirmPassword) {
        alert("Passwords do not match.");
        return false;
    }
    if (password.length < 3) {
        alert("Password must be at least 3 characters long.");
        return false;
    }
    return true;
}

    </script>

</body>

</html>
