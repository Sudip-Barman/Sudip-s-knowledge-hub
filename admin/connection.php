<?php
$servername = "localhost";
$username = "root";
$password = "Sudip@555";
$dbname = "sudip-knowledge-hub";

$conn =  mysqli_connect($servername,$username,$password,$dbname);

if($conn)
{
  //  echo "Connection successfull!";
} else {
    echo "connection failed!".mysqli_connect_error();
}
?>