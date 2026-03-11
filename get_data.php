<?php
include("db.php");

$sql = "SELECT * FROM students";
$result = mysqli_query($conn,$sql);

echo "<b>mysqli_fetch_assoc</b><br>";

while($row = mysqli_fetch_assoc($result)){
    echo $row['id']." "
    .$row['name']." "
    .$row['age']." "
    .$row['email']." "
    .$row['phone']." "
    .$row['city']."<br>";
}