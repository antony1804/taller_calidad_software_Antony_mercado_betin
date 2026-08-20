<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="css.css">
</head>

<body>

    <div class="login-container">

        <h2>Crear Cuenta</h2>

        <form method="post">

           <?php
            include ("conexion.php");
            include ("controllerRegis.php");
            ?>

            <div class="campo">
                <label for="nombres">Nombres</label>
                <input 
                    type="text" 
                    id="nombres" 
                    name="nombres" 
                    placeholder="Ingrese sus nombres"
                    required
                >
            </div>

            <div class="campo">
                <label for="apellidos">Apellidos</label>
                <input 
                    type="text" 
                    id="apellidos" 
                    name="apellidos" 
                    placeholder="Ingrese sus apellidos"
                    required
                >
            </div>

            <div class="campo">
                <label for="clave">Contraseña</label>
                <input 
                    type="password" 
                    id="clave" 
                    name="clave" 
                    placeholder="Ingrese su contraseña"
                    required
                >
            </div>
             <a href="login.php">Volver al login</a>
            <button type="submit" name="boton" value="1">
                REGISTRARSE
            </button>

        </form>

    </div>

</body>

</html>