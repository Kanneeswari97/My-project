<?php
session_start();
$username=$_POST["username"];
$password=$_POST["password"];
if($username=="admin" && $password=="1234")
{
$_SESSION["user"]=$username;
setcookie("username",$username,time()+3600);
echo "Login Successful <br>";
echo "<a href='home_session.php'>Go to Home</a>";
}
else
{
echo "Login Failed";
}
?>
