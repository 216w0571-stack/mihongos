<?php
include "../db.php";
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// Obtener ID del hongo
$id_hongo = $_GET['id'] ?? null;
if(!$id_hongo){
    die("Hongo no encontrado");
}

// Traer datos del hongo
$stmt = $conn->prepare("SELECT * FROM hongos WHERE id_hongo=?");
$stmt->bind_param("i", $id_hongo);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if(!$row) die("Hongo no encontrado");

// Traer imágenes adicionales
$imgsRes = $conn->query("SELECT * FROM hongos_imagenes WHERE id_hongo=$id_hongo");
$imagenes = $imgsRes->fetch_all(MYSQLI_ASSOC);

// Procesar formulario
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nombre_es = $_POST['nombre_es'];
    $descripcion_es = $_POST['descripcion_es'];
    $usos = $_POST['usos'];
    $tecnicas_recoleccion = $_POST['tecnicas_recoleccion'];
    $cultivo = $_POST['cultivo'];
    $conservacion = $_POST['conservacion'];
    $ritualidad = $_POST['ritualidad'];
    $significado_local = $_POST['significado_local'];
    $tipo = $_POST['tipo'];
    $comestible = $_POST['comestible'];

    if(isset($_FILES['imagen_portada']['tmp_name']) && $_FILES['imagen_portada']['tmp_name'] != ""){
    $ext = pathinfo($_FILES['imagen_portada']['name'], PATHINFO_EXTENSION);
    $nombreArchivo = 'hongo_'.$id_hongo.'_'.time().'.'.$ext;
    $destino = "../imagen/".$nombreArchivo;
    move_uploaded_file($_FILES['imagen_portada']['tmp_name'], $destino);
    $imgPortadaData = $nombreArchivo;
} else {
    $imgPortadaData = $row['imagen']; // Mantener anterior
}
 $sql = "UPDATE hongos SET 
        nombre_es=?, 
        descripcion_es=?, 
        usos=?, 
        tecnicas_recoleccion=?, 
        cultivo=?, 
        conservacion=?, 
        ritualidad=?, 
        significado_local=?, 
        tipo=?, 
        comestible=?, 
        imagen=? 
        WHERE id_hongo=?";

    // Actualizar hongo
     $stmtUpd = $conn->prepare($sql);
    $stmtUpd->bind_param(
        "sssssssssssi",
        $nombre_es,
        $descripcion_es,
        $usos,
        $tecnicas_recoleccion,
        $cultivo,
        $conservacion,
        $ritualidad,
        $significado_local,
        $tipo,
        $comestible,
        $imgPortadaData,
        $id_hongo
    );
     if ($stmtUpd->execute()) {
        header("Location: dashboard.php?msg=✅ Hongo actualizado");
        exit;
    } else {
        echo "❌ Error al actualizar: " . $stmtUpd->error;
    }
    $stmtUpd->close();

    // Subir nuevas imágenes adicionales (hasta completar 5)
    $maxImgs = 5;
    $countExisting = count($imagenes);
    if(isset($_FILES['imagenes_adicionales'])){
        foreach($_FILES['imagenes_adicionales']['tmp_name'] as $tmp){
            if($tmp && $countExisting < $maxImgs){
                $imgData = file_get_contents($tmp);
                $stmtImg = $conn->prepare("INSERT INTO hongos_imagenes (id_hongo, imagen) VALUES (?, ?)");
                $stmtImg->bind_param("ib", $id_hongo, $imgData);
                $stmtImg->send_long_data(1, $imgData);
                $stmtImg->execute();
                $countExisting++;
            }
        }
    }
}

// Eliminar imagen adicional
if(isset($_GET['delete_img'])){
    $idImg = (int)$_GET['delete_img'];
    $conn->query("DELETE FROM hongos_imagenes WHERE id=$idImg");
    header("Location: editar.php?id=$id_hongo");
    exit;

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Hongo</title>
<style>
body{font-family:system-ui,Segoe UI,Arial;margin:0;padding:0;background:#f5f6fa;}
.container{max-width:900px;margin:20px auto;padding:20px;background:white;border-radius:10px;box-shadow:0 2px 12px rgba(0,0,0,0.1);}
h1{text-align:center;color:#2c3e50;}
form label{display:block;margin:10px 0 5px;font-weight:bold;}
input[type=text], textarea, select{width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;}
input[type=file]{margin:5px 0;}
button{background:#2980b9;color:white;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;margin-top:15px;}
button:hover{background:#3498db;}
img{margin:5px;border-radius:6px;border:1px solid #ccc;}
.deleteBtn{color:red;text-decoration:none;font-weight:bold;}
</style>
</head>
<body>
<div class="container">
<h1>Editar Hongo</h1>
<form method="POST" enctype="multipart/form-data">
<label>Nombre del hongo</label>
<input type="text" name="nombre_es" required value="<?= htmlspecialchars($row['nombre_es']) ?>">

<label>Descripción</label>
<textarea name="descripcion_es"><?= htmlspecialchars($row['descripcion_es']) ?></textarea>

<label>Usos</label>
<textarea name="usos"><?= htmlspecialchars($row['usos']) ?></textarea>

<label>Técnicas de Recolección</label>
<textarea name="tecnicas_recoleccion"><?= htmlspecialchars($row['tecnicas_recoleccion']) ?></textarea>

<label>Cultivo</label>
<textarea name="cultivo"><?= htmlspecialchars($row['cultivo']) ?></textarea>

<label>Conservación</label>
<textarea name="conservacion"><?= htmlspecialchars($row['conservacion']) ?></textarea>

<label>Ritualidad</label>
<textarea name="ritualidad"><?= htmlspecialchars($row['ritualidad']) ?></textarea>

<label>Significado Local</label>
<textarea name="significado_local"><?= htmlspecialchars($row['significado_local']) ?></textarea>

<label>Tipo</label>
<select name="tipo" required>
    <option value="">Selecciona tipo</option>
    <option value="0">Silvestre 🌳</option>
    <option value="1">Cultivo 🌱</option>
</select>

<label>Comestible</label>
<select name="comestible" required>
     <option value="">Selecciona tipo</option>
    <option value="Sí" <?= $row['comestible']=="Sí" ? "selected" : "" ?>>✅ Comestible</option>
    <option value="No" <?= $row['comestible']=="No" ? "selected" : "" ?>>❌ No Comestible</option>
</select>

<label>Imagen Portada</label>
<?php if($row['imagen']): ?>
<img src="data:image/jpeg;base64,<?= base64_encode($row['imagen']) ?>" width="120">
<?php endif; ?>
<input type="file" name="imagen_portada" accept="image/*">

<label>Imágenes Adicionales (máx 5)</label>
<?php foreach($imagenes as $img): ?>
<div style="display:inline-block;text-align:center;">
<img src="data:image/jpeg;base64,<?= base64_encode($img['imagen']) ?>" width="100">
<a class="deleteBtn" href="?id=<?= $id_hongo ?>&delete_img=<?= $img['id'] ?>" onclick="return confirm('¿Eliminar esta imagen?');">X</a>
</div>
<?php endforeach; ?>
<input type="file" name="imagenes_adicionales[]" accept="image/*" multiple>

<button type="submit">Guardar cambios</button>
</form>
</div>
</body>
</html>
