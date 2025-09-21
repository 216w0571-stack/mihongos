<?php
// =============================
// Conexión a la base de datos
// =============================
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "micodat";

$conn = new mysqli($host, $usuario, $password, $bd);
if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
}

// =============================
// Obtener ID del hongo
// =============================
$id_hongo = $_GET['id'] ?? null;
if (!$id_hongo) {
    die("❌ Hongo no especificado.");
}

// =============================
// Obtener datos del hongo
// =============================
$stmt = $conn->prepare("SELECT * FROM hongos WHERE id_hongo = ?");
$stmt->bind_param("i", $id_hongo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("⚠️ Hongo no encontrado.");
}

$hongo = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($hongo['nombre_es']) ?> - Micodat</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #d6ecd3ff;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: #bbecf0ff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.2);
        }
        h1 {
            text-align: center;
            color: #77dba1ff;
             }

        img {
            display: block;
            margin: 20px auto;
            max-width: 200px;
            width: 100%;
            border-radius: 8px;
            object-fit: cover;
        }
        .info {
            margin-top: 20px;
        }
        .info p {
            margin: 8px 0;
            line-height: 1.5;
        }
        .label {
            font-weight: bold;
            color: #2980b9;
        }
        .comestible {
            font-weight: bold;
            color: #e67e22;
            text-align: center;
            margin-top: 15px;
            font-size: 1.2em;
        }
        .volver {
            display: block;
            width: 180px;
            margin: 25px auto 0 auto;
            padding: 10px;
            text-align: center;
            background: #2980b9;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        .volver:hover {
            background: #1c5980;
        }

    </style>
</head>
<body>
    <div class="container">

<?php 
$imagen = !empty($hongo['imagen']) ? $hongo['imagen'] : 'default.jpg';
?>
<img src="imagen/<?= htmlspecialchars($imagen) ?>" 
     alt="<?= htmlspecialchars($hongo['nombre_es']) ?>" 
     class="hongo-imagen">

    </div>
    <div class="contenido">
        <h1><?= htmlspecialchars($hongo['nombre_es']) ?></h1>
            <p><span class="label">Descripción:</span> <?= htmlspecialchars($hongo['descripcion_es']) ?></p>
            <p><span class="label">Usos:</span> <?= nl2br(htmlspecialchars($hongo['usos'])) ?></p>
            <p><span class="label">Técnicas de Recolección:</span> <?= nl2br(htmlspecialchars($hongo['tecnicas_recoleccion'])) ?></p>
            <p><span class="label">Cultivo:</span> <?= nl2br(htmlspecialchars($hongo['cultivo'])) ?></p>
            <p><span class="label">Conservación:</span> <?= nl2br(htmlspecialchars($hongo['conservacion'])) ?></p>
            <p><span class="label">Ritualidad:</span> <?= nl2br(htmlspecialchars($hongo['ritualidad'])) ?></p>
            <p><span class="label">Significado Local:</span> <?= nl2br(htmlspecialchars($hongo['significado_local'])) ?></p>
            <p><span class="label">Tipo de hongo:</span> <?= nl2br(htmlspecialchars($hongo['tipo'])) ?></p>
        </div>

        <p class="comestible"><?= $hongo['comestible'] ? "✅ Comestible" : "❌ No comestible" ?></p>

        <a href="index.php" class="volver">⬅ Volver a la lista</a>
    </div>
</body>
</html>
<?php $conn->close(); ?>
