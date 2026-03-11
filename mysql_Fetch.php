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

echo "<br><br><b>mysqli_fetch_array</b><br>";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_array($result);
print_r($row);

echo "<br><br><b>mysqli_fetch_row</b><br>";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_row($result);
print_r($row);

echo "<br><br><b>mysqli_fetch_all</b><br>";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_all($result);
print_r($row);
