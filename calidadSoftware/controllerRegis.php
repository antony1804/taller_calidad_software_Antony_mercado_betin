
<?php
if (!empty($_POST["boton"])){
 if (empty($_POST["nombres"]) || empty($_POST["apellidos"] ) || empty($_POST["clave"])){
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
    $nombre=$_POST["nombres"];
    $apellidos=$_POST["apellidos"];
    $clave=$_POST["clave"];
    $sql=$conn->query(" INSERT INTO usuarios (nombre,apellidos,clave) VALUES ('$nombre','$apellidos','$clave')");
    if ($sql){
     echo '<div style="
     background-color: #fff3cd;
    color: #856404;
    border-left: 4px solid #ffc107;
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 14px;
">EL USUARIO SE REGISTRO CORRECTAMENTE </div>'; 
    } else {
        echo '<div style="
     background-color: #fff3cd;
    color: #856404;
    border-left: 4px solid #ffc107;
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 14px;
">EL USUARIO YA EXISTE O VERIFIQUE LOS DATOS</div>';  
    }
 }
} 
?>