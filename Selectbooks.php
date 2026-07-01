<?php
session_start();
$email = $_SESSION['user'];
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
<title>Library Book Selection</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<style>
body {
  margin: 0;
  font-family: Arial, sans-serif;
}
.banner {
  background-image: url('https://miro.medium.com/v2/resize:fit:1400/0*cqPWt_uqeZgPWRby');
  height: 350px;
  background-size: cover;
  background-position: center;
}
.container {
  max-width: 900px;
  margin: auto;
  padding: 20px;
}
.form-row {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  margin-bottom: 15px;
}
.book-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
}
button {
  padding: 10px 20px;
  margin-top: 20px;
  cursor: pointer;
}
.book-card {
  transition: 0.3s;
  border-radius: 10px;
}
.book-card:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.selected {
  border: 2px solid green;
}
.selected .btn {
  background-color: green;
  color: white;
}
.card-img-top {
  height: 200px;
  object-fit: cover;
}
@media (max-width: 600px) {
  .banner {
    height: 220px;
  }

  .book-grid {
    grid-template-columns: 1fr;
  }

  .card-body {
    font-size: 14px;
  }
}
</style>
</head>

<body>

<div class="banner"></div>

<div class="container">
<form action="code/actionselectbook.php" method="post">

  
  <div class="form-row">
  <div class="card w-100" style="text-align: center;">
  <div class="card-body">
    <h3 class="card-title" >ID:<?php echo $row['id_user']; ?></h3>
    <h4 class="card-title" >Name:<?php echo $row['name']; ?></h4>
    <h5 class="card-title" >Email:<?php echo $row['email']; ?></h5>
    <h6 class="card-title" >Gender:<?php echo $row['gender']; ?></h6>
    <h6 class="card-title" >You_are:<?php echo $row['you_are']; ?></h6>

    
  </div>
</div>
  </div>
<br>
  <h2 style="text-align:center;">Select Books (Only 1)</h2>
<br>
  
  <div class="book-grid">
    <?php 
    $sel = " select * from addproduct ";
    
    $query = mysqli_query($conn,$sel);
    while($row1=mysqli_fetch_array($query)){

    
    ?>
   <div class="card book-card">
    
    

  <img name="img" src="admin/image/<?php echo $row1['image']; ?>" class="card-img-top" alt="Book Image">

  <div class="card-body">
    <h5 class="card-title" name="title"><?php echo $row1['title']; ?></h5>
    <p class="card-text mb-1" name="author">Author: <?php echo $row1['author'];?></p>
    <p class="card-text mb-1" name="edition">Edition: <?php echo $row1['edition']; ?></p>
    <p class="card-text mb-1" name="category">Category: <?php echo $row1['category']; ?></p>

  
    <p class="mb-1">⭐⭐⭐⭐☆ (4/5)</p>
    <p class="text-success">Available</p>
    
    <!-- Select button -->
 <input type="radio" 
name="book_id" 
required 
id="book<?php echo $row1['id']; ?>" 
value="<?php echo $row1['id']; ?>" 
hidden>

<label for="book<?php echo $row1['id']; ?>" class="btn btn-outline-primary w-100">
  Select Book
</label>
  </div>
</div>
<?php } ?>
    
  </div>
</div> 

 <div class="text-center mt-4">
  <button type="submit" class="btn btn-success btn-lg px-5"> 📚 Submit Selection </button>
</div>

</form>
</div>

<script>
const cards = document.querySelectorAll('.book-card');

cards.forEach(card => {
  card.addEventListener('click', () => {
    const radio = card.querySelector('input[name="book_id"]');
    radio.checked = true;

    document.querySelectorAll('.book-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>