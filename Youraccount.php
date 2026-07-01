<?php
session_start();
$email = $_SESSION['user'];
$book_id = $_SESSION['book_id'];

$conn = mysqli_connect("localhost","root","","lms");
$sel = "select * from form_registration where email='$email'";

$query= mysqli_query($conn,$sel);
$row = mysqli_fetch_array($query,MYSQLI_BOTH);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Account</title>
    <link rel="stylesheet" href="youracount.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
      *{
        margin: 0%;
        padding: 0%;
      }
     
      *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    font-family: 'Poppins', sans-serif;
    background-color: #f5f5f5;
}
.card-title{
    font-weight: 500;
    color: #333;
}

p{
    color: #555;
    font-size: 14px;
}

h3, h4, h5, h6{
    margin-bottom: 8px;
}
/* Main container */
.main{
    width: 100%;
    padding: 20px;
}

/* User Profile Card */
.form-row{
    width: 100%;
    max-width: 600px;
    margin: 20px auto;
}

.card{
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    padding: 20px;
}

.book-grid{
    display: flex;
    justify-content: center;
    margin-top: 30px;
}

.book-card{
    width: 300px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.book-card:hover{
    transform: translateY(-5px);
}

/* Image fix */
.book-card img{
    width: 100%;
    height: 200px;
    object-fit: cover;
}

/* Text area */
.card-body{
    padding: 15px;
    text-align: left;
}

/* Button */
.btn{
    display: inline-block;
    margin-top: 10px;
    padding: 10px 15px;
    background: linear-gradient(45deg, #28a745, #218838);
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    transition: 0.3s;
}

.btn:hover{
    background: linear-gradient(45deg, #218838, #1e7e34);
    transform: scale(1.05);
}
        
    </style>
</head>
<body>
    <div class="main">
    <div class="form-row">
  <div class="card w-100" style="text-align: center;">
  <div class="card-body">
    <h2 class="card-title">ID: <?php echo $row['id_user']; ?></h2><br>
    <h3 class="card-title">Name: <?php echo $row['name']; ?></h3><br>
    <h4 class="card-title">Email: <?php echo $row['email']; ?></h4><br>
    <h5 class="card-title">Gender: <?php echo $row['gender']; ?></h5><br>
    <h5 class="card-title">You_are: <?php echo $row['you_are']; ?></h5><br>
    
  </div>
</div>
  </div>
       
       <div class="book-grid">
    <?php 
    $sel1 = " select * from addproduct where id='$book_id'";
    
    $query1 = mysqli_query($conn,$sel1);
    while($row1=mysqli_fetch_array($query1)){
    ?>
   
  <div class="book-card">
    
    <img src="admin/image/<?php echo $row1['image']; ?>" alt="Book Image">

    <div class="card-body">
      <h5><?php echo $row1['title']; ?></h5>

      <p>Author: <?php echo $row1['author'];?></p>
      <p>Edition: <?php echo $row1['edition']; ?></p>
      <p>Category: <?php echo $row1['category']; ?></p>

      <p>⭐⭐⭐⭐☆ (4/5)</p>

      <a href="..." download class="btn">
        Download Book
      </a>
    </div>

  </div>
</div>
<?php } ?>
     
  </div> 
       
    </div>
</body>

</html>
