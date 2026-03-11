<?php

echo "<h2>PHP File System Example</h2>";

/* 1. Create and Write File */

$file = fopen("sample.txt","w");
fwrite($file,"Hello Welcome to PHP File System");
fclose($file);

echo "1. File Created and Data Written <br><br>";



/* 2. Read File */

$file = fopen("sample.txt","r");
$content = fread($file,filesize("sample.txt"));
fclose($file);

echo "2. Reading File Content:<br>";
echo $content."<br><br>";



/* 3. Append Data */

$file = fopen("sample.txt","a");
fwrite($file,"\nThis is appended text");
fclose($file);

echo "3. Data Appended to File <br><br>";



/* 4. Check File Exists */

if(file_exists("sample.txt"))
{
    echo "4. File Exists <br><br>";
}
else
{
    echo "4. File Not Found <br><br>";
}



/* 5. Create Directory */

if(!file_exists("myfolder"))
{
    mkdir("myfolder");
    echo "5. Directory Created <br><br>";
}



/* 6. List Files in Current Directory */

echo "6. Files in Current Directory:<br>";

$dir = opendir(".");

while(($file = readdir($dir)) !== false)
{
    echo $file."<br>";
}

closedir($dir);

echo "<br>";



/* 7. Delete File */

if(file_exists("sample.txt"))
{
    unlink("sample.txt");
    echo "7. File Deleted <br><br>";
}



/* 8. Delete Directory */

if(file_exists("myfolder"))
{
    rmdir("myfolder");
    echo "8. Directory Deleted <br>";
}

?>