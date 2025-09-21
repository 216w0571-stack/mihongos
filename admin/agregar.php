<?php
include "../db.php";
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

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

    // Imagen portada
    $imgPortadaData = null;
    if(isset($_FILES['imagen_portada']['tmp_name']) && $_FILES['imagen_portada']['tmp_name'] != ""){
        $imgPortadaData = file_get_contents($_FILES['imagen_portada']['tmp_name']);
    }

    // Insert hongo principal
    $stmt = $conn->prepare("INSERT INTO hongos 
        (nombre_es, descripcion_es, usos, tecnicas_recoleccion, cultivo, conservacion, ritualidad, significado_local, tipo, comestible, imagen) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $nombre_es, $descripcion_es, $usos, $tecnicas_recoleccion, $cultivo, $conservacion, $ritualidad, $significado_local, $tipo, $comestible, $imgPortadaData);
    $stmt->send_long_data(10, $imgPortadaData); 
    $stmt->execute();
    $id_hongo = $conn->insert_id;

    // Imágenes adicionales (hasta 5)
    $maxImgs = 5; $count = 0;
    if(isset($_FILES['imagenes_adicionales'])){
        foreach($_FILES['imagenes_adicionales']['tmp_name'] as $tmp){
            if($tmp && $count < $maxImgs){
                $imgData = file_get_contents($tmp);
                $stmtImg = $conn->prepare("INSERT INTO hongos_imagenes (id_hongo, imagen) VALUES (?, ?)");
                $stmtImg->bind_param("ib", $id_hongo, $imgData);
                $stmtImg->send_long_data(1, $imgData);
                $stmtImg->execute();
                $count++;
            }
        }
    }

    header("Location: dashboard.php?msg=Hongo agregado");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Hongo</title>
<style>
body{font-family:system-ui,Segoe UI,Arial;margin:0;padding:0;background:#f8f9fa;}
.container{max-width:900px;margin:20px auto;padding:20px;background:white;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);}
h1{text-align:center;color:#2c3e50;}
form label{display:block;margin:10px 0 5px;font-weight:bold;}
input[type=text], textarea, select{width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;}
input[type=file]{margin:5px 0;}
button{background:#27ae60;color:white;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;margin-top:15px;}
button:hover{background:#2ecc71;}
.img-preview{margin:10px 0; display:flex; gap:10px; flex-wrap:wrap;}
.img-preview img{width:120px; height:120px; object-fit:cover; border-radius:8px; border:1px solid #ccc;}
</style>
</head>
<body>
<div class="container">
<h1>Agregar Nuevo Hongo</h1>
<form method="POST" enctype="multipart/form-data">
<label>Nombre del hongo</label>
<input type="text" name="nombre_es" required>

<label>Descripción</label>
<textarea name="descripcion_es"></textarea>

<label>Usos</label>
<textarea name="usos"></textarea>

<label>Técnicas de Recolección</label>
<textarea name="tecnicas_recoleccion"></textarea>

<label>Cultivo</label>
<textarea name="cultivo"></textarea>

<label>Conservación</label>
<textarea name="conservacion"></textarea>

<label>Ritualidad</label>
<textarea name="ritualidad"></textarea>

<label>Significado Local</label>
<textarea name="significado_local"></textarea>

<label>Tipo</label>
<select name="tipo" required>
    <option value="">Selecciona tipo</option>
    <option value="0">Silvestre 🌳</option>
    <option value="1">Cultivo 🌱</option>
</select>

<label>Comestible</label>
<select name="comestible" required>
    <option value="">Selecciona opción</option>
    <option value="1">Sí</option>
    <option value="0">No</option>
</select>

<label>Imagen Portada</label>
<input type="file" name="imagen_portada" accept="image/*">

<label>Imágenes Adicionales (máx 5)</label>
<input type="file" name="imagenes_adicionales[]" accept="image/*" multiple>

<button type="submit">Agregar Hongo</button>
</form>
</div>

<script>
function previewImage(input, previewId){
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';
    if(input.files && input.files[0]){
        const reader = new FileReader();
        reader.onload = function(e){
            const img = document.createElement('img');
            img.src = e.target.result;
            preview.appendChild(img);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function previewMultipleImages(input, previewId){
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';
    if(input.files){
        Array.from(input.files).forEach(file=>{
            const reader = new FileReader();
            reader.onload = function(e){
                const img = document.createElement('img');
                img.src = e.target.result;
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    }
}
</script>
</body>
</html>
