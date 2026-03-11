<?php
include "db.php";
?>

<h3>Update Student</h3>

<form method="post">
    ID: <input type="number" name="id"><br><br>
    Name: <input type="text" name="name"><br><br>
    Age: <input type="number" name="age"><br><br>
    Email: <input type="email" name="email"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    City: <input type="text" name="city"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){

$id    = $_POST['id'];
$name  = $_POST['name'];
$age   = $_POST['age'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$city  = $_POST['city'];

$sql="UPDATE students 
SET name='$name', age='$age', email='$email', phone='$phone', city='$city'
WHERE id='$id'";

$result=mysqli_query($conn,$sql);

if($result){
    echo "Data Updated Successfully";
}else{
    echo "Update Failed";
}
}
?>. 