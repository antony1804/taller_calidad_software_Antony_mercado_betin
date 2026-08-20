<?php
if (!empty($_POST["boton"])){
 if (empty($_POST["usuario"]) || empty($_POST["clave"])){
    echo '<div style="
     background-color: #fff3cd;
    color: #856404;
    border-left: 4px solid #ffc107;
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 14px;
">LOS CAMPOS ESTAN VACIOS</div>';
 } else {
    $nombre=$_POST["usuario"];
    $clave=$_POST["clave"];
    $sql=$conn->query(" select * from usuarios where nombre='$nombre' and clave='$clave' ");
    if ($datos=$sql->fetch_object()){
     header("location:inicio.php");
    } else {
        echo '<div style="
     background-color: #fff3cd;
    color: #856404;
    border-left: 4px solid #ffc107;
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 14px;
">EL USUARIO NO EXISTE VERIFIQUE SUS DATOS </div>';  
    }
 }
} 
?>