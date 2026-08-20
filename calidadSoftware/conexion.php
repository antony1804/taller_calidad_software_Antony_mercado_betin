<?php
$host= "localhost";
$user= "root";
$password= "";
$db="calidadSoftware";

$conn = new mysqli($host,$user,$password,$db);
if ($conn -> connect_errno) {
    echo "la conexion fallo";
}
else 
   

?>