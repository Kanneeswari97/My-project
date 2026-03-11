<?php
include("db.php");

$data = json_decode(file_get_contents("php://input"), true);

$name  = $data['name'];
$age   = $data['age'];
$email = $data['email'];
$phone = $data['phone'];
$city  = $data['city'];

$sql = "INSERT INTO students (name,age,email,phone,city)
        VALUES ('$name','$age','$email','$phone','$city')";

$result = mysqli_query($conn,$sql);

if($result){
    echo json_encode(["message"=>"Data inserted successfully"]);
}else{
    echo json_encode(["message"=>"Insert failed"]);
}
?>.  