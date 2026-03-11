<?php
session_start();
echo "Session User : ".$_SESSION["user"];
echo "<br>";
echo "Cookie User : ".$_COOKIE["username"];
?>