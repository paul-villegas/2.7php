<?php
// tabla.php
// Ejercicio 3: Generación dinámica con funciones y ciclos

function generarTabla($numero) {
    echo "<h3>Tabla de multiplicar del $numero</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Operación</th><th>Resultado</th></tr>";
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo "<tr><td>$numero x $i</td><td>$resultado</td></tr>";
    }
    echo "</table>";
}

$numero = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["numero"])) {
        $error = "<p style='color:red;'>Por favor ingresa un número.</p>";
    } elseif (!is_numeric($_POST["numero"])) {
        $error = "<p style='color:red;'>Debe ingresar un valor numérico.</p>";
    } else {
        $numero = htmlspecialchars($_POST["numero"]);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Multiplicar en PHP</title>
</head>
<body>
    <h2>Generar Tabla de Multiplicar</h2>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        Ingresa un número: <input type="text" name="numero" value="<?php echo $numero; ?>">
        <input type="submit" value="Generar">
    </form>
    <?php
    if (!empty($error)) {
        echo $error;
    } elseif (!empty($numero)) {
        generarTabla($numero);
    }
    ?>
</body>
</html>