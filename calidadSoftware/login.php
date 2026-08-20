<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="css.css">
</head>

<body>

    <div class="login-container">
        <h2>Iniciar Sesión</h2>

        <form method="post" >

            <?php
            include ("conexion.php");
            include ("controller.php");
            ?>
            <div class="campo">
                <label for="usuario">Nombre de usuario</label>
                <input 
                    type="text" 
                    id="usuario" 
                    name="usuario" 
                    placeholder="Ingrese su usuario"
                    required
                >
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input 
                    type="password" 
                    id="password" 
                    name="clave" 
                    placeholder="Ingrese su contraseña"
                    required
                >
            </div>
            <a href="register.php">¿No tienes una cuenta? Regístrate</a>
            <br><br>
              <button type="submit" name="boton" value="1">
                INGRESAR
            </button>
            
        </form>
    </div>

</body>
</html>