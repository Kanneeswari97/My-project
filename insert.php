<?php
include "db.php";
?>
<form method="post">
    Name: <input type="text" name="name"><br><br>
    Age: <input type="number" name="age"><br><br>
    Email: <input type="email" name="email"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    City: <input type="text" name="city"><br><br>

    <button type="submit" name="save">Insert</button>
</form>

<?php
if (isset($_POST['save'])) {

    $name  = $_POST['name'];
    $age   = $_POST['age'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city  = $_POST['city'];

    $sql = "INSERT INTO students (name, age, email, phone, city)
            VALUES ('$name', '$age', '$email', '$phone', '$city')";

    mysqli_query($conn, $sql);

    echo " Data Inserted Successfully";
}
?>

