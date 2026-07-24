<?php
mysqli_report(MYSQLI_REPORT_OFF); 

$host = "localhost";
$user = "root";
$pass = "";
$db   = "dbinterfaz";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . htmlspecialchars($conn->connect_error));
}

$resultado_html = "";
$stats_html = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["sql"])) {
    $inicio = microtime(true);
    $res = $conn->query($_POST["sql"]);
    $tiempo_ms = round((microtime(true) - $inicio) * 1000, 2);

    if ($res === false) {
        $resultado_html = "<p class='msg error'>Error: " . htmlspecialchars($conn->error) . "</p>";
    } elseif ($res === true) {
        $filas_afectadas = $conn->affected_rows;
        $resultado_html = "<p class='msg ok'>Ejecutado correctamente.</p>";
        $stats_html = "<span>Filas afectadas: <b>{$filas_afectadas}</b></span><span>Tiempo: <b>{$tiempo_ms} ms</b></span>";
    } elseif ($res->num_rows > 0) {
        $resultado_html = "<table border='1' cellpadding='5'><tr>";
        foreach ($res->fetch_fields() as $col) {
            $resultado_html .= "<th>" . htmlspecialchars($col->name) . "</th>";
        }
        $resultado_html .= "</tr>";
        while ($fila = $res->fetch_assoc()) {
            $resultado_html .= "<tr>";
            foreach ($fila as $valor) {
                $resultado_html .= "<td>" . htmlspecialchars($valor) . "</td>";
            }
            $resultado_html .= "</tr>";
        }
        $resultado_html .= "</table>";
        $stats_html = "<span>Filas devueltas: <b>{$res->num_rows}</b></span><span>Tiempo: <b>{$tiempo_ms} ms</b></span>";
    } else {
        $resultado_html = "<p class='msg'>Sin resultados</p>";
        $stats_html = "<span>Filas devueltas: <b>0</b></span><span>Tiempo: <b>{$tiempo_ms} ms</b></span>";
    }
}
?>


<html>
<head>
    <title>SQL Console</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="contenedor">
        <h2>CONSOLA SQL</h2>
        <form method="POST">
            <textarea name="sql" rows="6" placeholder="Escribe tu consulta SQL aquí..."><?= htmlspecialchars($_POST["sql"] ?? "") ?></textarea>
            <button type="submit">Ejecutar</button>
        </form>

        <h3>Resultado</h3>
        <?php if ($stats_html): ?>
            <div class="stats"><?= $stats_html ?></div>
        <?php endif; ?>
        <div class="resultado"><?= $resultado_html ?></div>

        <div class="footer">Hecho por: Suñagua Leonardini Carlos Enrique</div>
    </div>
</body>
</html>