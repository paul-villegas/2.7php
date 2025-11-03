<?php
// formulario.php
// Ejercicio 2: Formularios y procesamiento con PHP (POST y SERVER)

$nombre = $edad = $correo = "";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["nombre"]) || empty($_POST["edad"]) || empty($_POST["correo"])) {
        $mensaje = "<p style='color:red;'>Por favor completa todos los campos.</p>";
    } else {
        $nombre = htmlspecialchars($_POST["nombre"]);
        $edad = htmlspecialchars($_POST["edad"]);
        $correo = htmlspecialchars($_POST["correo"]);

        $mensaje = "<p style='color:green;'>¡Bienvenido, $nombre! Tienes $edad años y tu correo es $correo.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario en PHP</title>
</head>
<body>
    <h2>Formulario con PHP (POST y SERVER)</h2>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        Nombre: <input type="text" name="nombre" value="<?php echo $nombre; ?>"><br><br>
        Edad: <input type="number" name="edad" value="<?php echo $edad; ?>"><br><br>
        Correo: <input type="text" name="correo" value="<?php echo $correo; ?>"><br><br>
        <input type="submit" value="Enviar">
    </form>
    <?php echo $mensaje; ?>
</body>
</html>